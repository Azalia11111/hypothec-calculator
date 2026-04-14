<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Calculator;
use App\Models\Calculation;
use App\Services\LoanCalculatorService;
use App\Mail\CalculationResultMail;

use Illuminate\Support\Facades\Mail;
class CalculatorController extends Controller
{
     protected LoanCalculatorService $svc;
    public function __construct(LoanCalculatorService $svc){ $this->svc=$svc; }

    public function index(){
        $calcs = Calculator::orderBy('id')->get();
        return view('calculator.index', compact('calcs'));
    }

    public function calculate(Request $r){
        $r->validate([
            'type'=>'required|in:mortgage,auto,consumer,pension',
            'cost'=>'nullable|numeric|min:0',
            'down_payment'=>'nullable|numeric|min:0',
            'term_years'=>'required|integer|min:0',
            'monthly_contribution'=>'nullable|numeric|min:0',
            'annual_return'=>'nullable|numeric|min:0',
            'initial_balance'=>'nullable|numeric|min:0',
            'email'=>'nullable|email',
        ]);

        $type = $r->input('type');
        $calculator = Calculator::where('key',$type)->firstOrFail();

        if (in_array($type,['mortgage','auto','consumer'])){
            $cost = (float)$r->input('cost',0);
            $down = (float)$r->input('down_payment',0);
            $loan = max(0, $cost - $down);
            $years = (int)$r->input('term_years',1);
            $result = $this->svc->calculateLoan($loan, (float)$calculator->annual_rate, $years);
            $params = ['cost'=>$cost,'down_payment'=>$down,'term_years'=>$years];
        } else {
            $monthly = (float)$r->input('monthly_contribution',0);
            $years = (int)$r->input('term_years',0);
            $annualReturn = (float)$r->input('annual_return',5.0);
            $initial = (float)$r->input('initial_balance',0.0);
            $result = $this->svc->calculatePension($monthly,$years,$annualReturn,$initial);
            $params = ['monthly'=>$monthly,'term_years'=>$years,'annual_return'=>$annualReturn,'initial'=>$initial];
        }

        
        $labels = [
          'loan_amount' => 'Сумма кредита',
          'annual_rate_percent' => 'Годовая ставка (%)',
          'monthly_rate' => 'Месячная ставка',
          'term_months' => 'Срок (мес.)',
          'monthly_payment' => 'Ежемесячный платёж',
          'total_payment' => 'Общая сумма выплат',
          'needed_income' => 'Необходимый доход',
          'total_factor' => 'Коэффициент',
         
          'monthly_contribution' => 'Ежемесячный взнос',
          'annual_return_percent' => 'Годовая доходность (%)',
          'future_value' => 'Будущая сумма',
        ];

        $translated = [];
        foreach ($result as $k => $v) {
            $label = $labels[$k] ?? $k;
            $translated[$label] = $v;
        }

        $calc = Calculation::create([
            'type'=>$type,
            'user_email'=>$r->input('email'),
            'params'=>$params,
            'result'=>$result
        ]);

      
        if ($r->filled('email')) {
        try {
            Mail::to($r->input('email'))->send(new CalculationResultMail($type, $params, $translated));
        } catch (Exception $e) {
           
            Log::error('Ошибка при отправке почты: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Не удалось отправить письмо.']);
        }
    }

   
    return response()->json(['status' => 'ok', 'data' => $translated, 'id' => $calc->id]);
}}