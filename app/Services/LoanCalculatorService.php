<?php
namespace App\Services;

class LoanCalculatorService {
    public function calculateLoan(float $loanAmount, float $annualRatePercent, int $termYears): array {
        $monthlyRate = $annualRatePercent / 12.0 / 100.0;
        $n = max(1, $termYears * 12);

        if ($monthlyRate == 0.0) {
            $monthlyPayment = $loanAmount / $n;
            $totalFactor = 1.0;
        } else {
            $totalFactor = pow(1 + $monthlyRate, $n);
            $monthlyPayment = $loanAmount * $monthlyRate * $totalFactor / ($totalFactor - 1);
        }

        $totalPayment = $monthlyPayment * $n;
        $neededIncome = $monthlyPayment * 2.5;

        return [
            'loan_amount' => round($loanAmount,2),
            'annual_rate_percent' => round($annualRatePercent,2),
            'monthly_rate' => round($monthlyRate,6),
            'term_months' => $n,
            'monthly_payment' => round($monthlyPayment,2),
            'total_payment' => round($totalPayment,2),
            'needed_income' => round($neededIncome,2),
            'total_factor' => round($totalFactor,6),
        ];
    }

    public function calculatePension(float $monthly, int $termYears, float $annualReturnPercent, float $initial=0.0): array {
        $r = $annualReturnPercent/100.0;
        $i = $r/12.0;
        $n = max(0, $termYears*12);

        if ($n===0) $fv = $initial;
        elseif ($i==0.0) $fv = $initial + $monthly*$n;
        else {
            $pow = pow(1+$i,$n);
            $fv = $initial*$pow + $monthly*(($pow-1)/$i);
        }

        return [
            'monthly_contribution' => round($monthly,2),
            'annual_return_percent' => round($annualReturnPercent,2),
            'term_months' => $n,
            'future_value' => round($fv,2),
        ];
    }
}
