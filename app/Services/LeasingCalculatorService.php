<?php

namespace App\Services;

/**
 * Computes estimated vehicle leasing rentals using a standard reducing-balance
 * amortization formula adjusted for upfront advance monthly rentals (down payments).
 */
class LeasingCalculatorService
{
    /**
     * Calculate estimated leasing breakdown.
     *
     * Formula:
     *   With $P = leaseAmount, $N = leasePeriodMonths, $D = downPaymentsCount,
     *   and monthly rate $r = (annualInterestRate / 100) / 12:
     *   - If $r === 0: $monthlyRental = $P / $N
     *   - If $r > 0:   $monthlyRental = $P / ($D + (1 - (1 + $r)^(-($N - $D))) / $r)
     *
     * @return array{
     *     lease_amount: float,
     *     lease_period: int,
     *     down_payments: int,
     *     annual_interest_rate: float,
     *     monthly_rental: float,
     *     upfront_payment: float,
     *     remaining_months: int,
     *     total_payments: float,
     *     total_interest: float
     * }
     */
    public function calculate(
        float $leaseAmount,
        int $leasePeriodMonths,
        int $downPaymentsCount,
        float $annualInterestRate
    ): array {
        $remainingMonths = max(1, $leasePeriodMonths - $downPaymentsCount);
        $monthlyRate = ($annualInterestRate / 100) / 12;

        if ($monthlyRate <= 0.0) {
            $monthlyRental = $leaseAmount / $leasePeriodMonths;
        } else {
            $annuityFactor = (1 - pow(1 + $monthlyRate, -$remainingMonths)) / $monthlyRate;
            $denominator = $downPaymentsCount + $annuityFactor;
            $monthlyRental = $denominator > 0 ? $leaseAmount / $denominator : 0.0;
        }

        $totalPayments = $monthlyRental * $leasePeriodMonths;
        $totalInterest = max(0.0, $totalPayments - $leaseAmount);
        $upfrontPayment = $monthlyRental * $downPaymentsCount;

        return [
            'lease_amount'         => round($leaseAmount, 2),
            'lease_period'         => $leasePeriodMonths,
            'down_payments'        => $downPaymentsCount,
            'annual_interest_rate' => round($annualInterestRate, 2),
            'monthly_rental'       => round($monthlyRental, 2),
            'upfront_payment'      => round($upfrontPayment, 2),
            'remaining_months'     => $remainingMonths,
            'total_payments'       => round($totalPayments, 2),
            'total_interest'       => round($totalInterest, 2),
        ];
    }
}
