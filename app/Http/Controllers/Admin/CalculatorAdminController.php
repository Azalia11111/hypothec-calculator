<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Calculator;
use App\Models\Calculation;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;
class CalculatorAdminController extends Controller {
    
         public function index(): View
    {
        $calcs = Calculator::all();
       
        return view('admin.calculators.index', compact('calcs'));
    }

    
    public function create(): View
    {
       
        return view('admin.calculators.create', ['model' => new Calculator()]);
    }

 /**
 * 
 *
 * @param  \Illuminate\Http\Request  $request  // 
 * @return \Illuminate\Http\RedirectResponse
 */
    public function store(Request $request): RedirectResponse // <-- Или так, если импортировали
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
             'key' => 'required|string|unique:calculators',
            
        ]);

        Calculator::create($data);

        return redirect()->route('admin.calculators.index')->with('success', 'Калькулятор успешно создан.');
    }

  
    public function edit(Calculator $calculator): View
    {
       
        return view('admin.calculators.edit', compact('calculator'));
    }

    
    public function update(Request $request, Calculator $calculator): RedirectResponse
    {
        $data = $request->validate([
           
            'key' => 'required|unique:calculators,key,' . $calculator->id,
            'name' => 'required',
            'annual_rate' => 'nullable|numeric'
        ]);

        $calculator->update($data);

       
        return redirect()->route('admin.calculators.index')->with('success', 'Калькулятор успешно обновлен.');
    }

    
    public function destroy(Calculator $calculator): RedirectResponse
    {
        $calculator->delete();

       
        return redirect()->route('admin.calculators.index')->with('success', 'Калькулятор успешно удален.');
    }

    public function calculations(): View
    {
     
        return view('admin.calculations.index', ['message' => 'Список расчетов']);
    }

  
    public function exportCsv(): \Illuminate\Http\Response
    {
        
        return response('CSV data here', 200, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="calculations.csv"',
        ]);
    }
}
