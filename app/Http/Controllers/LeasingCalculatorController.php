<?php

namespace App\Http\Controllers;

use App\Services\LeasingCalculatorService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Validator;

class LeasingCalculatorController extends Controller
{
    public function __construct(private readonly LeasingCalculatorService $leasingService)
    {
    }

    public function index(Request $request)
    {
        $hasInput = $request->hasAny(['lease_amount', 'lease_period', 'down_payments', 'interest_rate']);
        $result = null;
        $errors = [];

        if ($hasInput) {
            [$result, $errors] = $this->runValidationAndCalculation($request);
        }

        return view('leasing-calculator', [
            'result' => $result,
            'validationErrors' => $errors,
        ]);
    }

    public function result(Request $request)
    {
        [$result, $errors] = $this->runValidationAndCalculation($request);

        return response()->json([
            'ok'     => empty($errors) && $result !== null,
            'errors' => $errors,
            'html'   => view('partials.leasing-result', [
                'result' => $result,
            ])->render(),
        ]);
    }

    private function runValidationAndCalculation(Request $request): array
    {
        $raw = [
            'lease_amount'  => $this->stripNumber($request->query('lease_amount')),
            'lease_period'  => $request->query('lease_period'),
            'down_payments' => $request->query('down_payments', '0'),
            'interest_rate' => $this->stripNumber($request->query('interest_rate')),
        ];

        $validator = Validator::make($raw, [
            'lease_amount'  => ['required', 'numeric', 'min:10000', 'max:1000000000'],
            'lease_period'  => ['required', 'integer', 'min:12', 'max:96'],
            'down_payments' => ['required', 'integer', 'min:0', 'max:5'],
            'interest_rate' => ['required', 'numeric', 'min:0', 'max:100'],
        ], [
            'lease_amount.required'  => 'Please enter a lease amount in LKR.',
            'lease_amount.numeric'   => 'Lease amount must be a valid number.',
            'lease_amount.min'       => 'Lease amount must be at least LKR 10,000.',
            'lease_amount.max'       => 'Lease amount cannot exceed LKR 1,000,000,000.',
            'lease_period.required'  => 'Please select a lease period between 12 and 96 months.',
            'lease_period.integer'   => 'Lease period must be a whole number of months.',
            'lease_period.min'       => 'Lease period must be at least 12 months.',
            'lease_period.max'       => 'Lease period cannot exceed 96 months.',
            'down_payments.required' => 'Please select the number of down payments (0 to 5 months).',
            'down_payments.integer'  => 'Number of down payments must be a whole number.',
            'down_payments.min'      => 'Number of down payments cannot be negative.',
            'down_payments.max'      => 'Number of down payments cannot exceed 5 months.',
            'interest_rate.required' => 'Please enter an annual interest rate (% p.a.).',
            'interest_rate.numeric'  => 'Annual interest rate must be a valid number.',
            'interest_rate.min'      => 'Annual interest rate cannot be negative.',
            'interest_rate.max'      => 'Annual interest rate cannot exceed 100%.',
        ]);

        if ($validator->fails()) {
            return [null, $validator->errors()->toArray()];
        }

        $data = $validator->validated();

        $result = $this->leasingService->calculate(
            (float) $data['lease_amount'],
            (int) $data['lease_period'],
            (int) $data['down_payments'],
            (float) $data['interest_rate']
        );

        return [$result, []];
    }

    private function stripNumber(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }
        $cleaned = str_replace([',', ' '], '', trim($value));
        return $cleaned === '' ? null : $cleaned;
    }
}
