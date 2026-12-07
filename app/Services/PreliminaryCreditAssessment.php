<?php

namespace App\Services;

use App\Models\LoanApplication;

class PreliminaryCreditAssessment
{
    public const MAX_TERM_MONTHS = 38;

    public function calculate(LoanApplication $application): array
    {
        $priceKobo = max(0, (int) $application->loan_car_price_kobo);
        $monthlyIncomeKobo = max(0, Money::toKobo($application->net_monthly_income ?? 0));
        $balanceKobo = intdiv($priceKobo * 60, 100);
        $monthlyInstallmentKobo = intdiv($balanceKobo, self::MAX_TERM_MONTHS)
            + ($balanceKobo % self::MAX_TERM_MONTHS > 0 ? 1 : 0);

        $paymentToIncomePercent = $monthlyIncomeKobo > 0
            ? round(($monthlyInstallmentKobo / $monthlyIncomeKobo) * 100, 1)
            : null;
        $score = $paymentToIncomePercent === null
            ? null
            : max(0, min(100, (int) round(100 - $paymentToIncomePercent)));

        $requiredDocuments = [
            'Government-issued ID / NIN slip' => $application->id_document_path,
            'Utility bill' => $application->utility_bill_path,
            '6-month personal bank statement' => $application->bank_statement_path,
        ];
        if ($application->applicant_type === 'Salary Earner') {
            $requiredDocuments['Employment / offer letter'] = $application->employment_letter_path;
            $requiredDocuments['Office ID card'] = $application->office_id_card_path;
            $requiredDocuments['3-month pay slip'] = $application->pay_slip_path;
        } elseif ($application->applicant_type === 'Business Owner') {
            $requiredDocuments['6-month business bank statement'] = $application->business_bank_statement_path;
            $requiredDocuments['CAC certificate'] = $application->cac_certificate_path ?: $application->cac_documents_path;
            $requiredDocuments['CAC Form 2'] = $application->cac_form2_path;
            $requiredDocuments['CAC Form 7'] = $application->cac_form7_path;
        }

        $documentsPresent = collect($requiredDocuments)
            ->filter(fn ($path) => filled($path))
            ->keys()
            ->all();

        return [
            'score' => $score,
            'estimated_monthly_installment_kobo' => $monthlyInstallmentKobo,
            'payment_to_income_percent' => $paymentToIncomePercent,
            'balance_financed_kobo' => $balanceKobo,
            'monthly_income_kobo' => $monthlyIncomeKobo,
            'documents_present' => $documentsPresent,
            'documents_required' => array_keys($requiredDocuments),
        ];
    }
}
