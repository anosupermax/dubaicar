<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanApplication extends Model
{
    protected $fillable = [
        'reference', 'applicant_type', 'full_name', 'phone', 'email', 'dob',
        'marital_status', 'nin', 'bvn', 'home_address', 'office_address',
        'employer_name', 'job_title', 'net_monthly_income', 'car_interest',
        'next_of_kin_name', 'next_of_kin_phone', 'next_of_kin_email',
        'next_of_kin_relationship', 'next_of_kin_address',
        'loan_car_id', 'loan_car_price_kobo',
        'passport_photo_path', 'id_document_path', 'utility_bill_path',
        'bank_statement_path', 'employment_letter_path', 'office_id_card_path',
        'pay_slip_path', 'business_bank_statement_path',
        'cac_documents_path', 'cac_certificate_path', 'cac_form2_path', 'cac_form7_path',
        'status', 'admin_notes',
    ];

    protected $casts = [
        'dob' => 'date',
        'net_monthly_income' => 'decimal:2',
        'loan_car_price_kobo' => 'integer',
    ];

    public function loanCar()
    {
        return $this->belongsTo(LoanCar::class);
    }

    public function kycVerifications()
    {
        return $this->hasMany(KycVerification::class);
    }

    public static function documentFields(): array
    {
        return [
            'passport_photo' => 'passport_photo_path',
            'id_document' => 'id_document_path',
            'utility_bill' => 'utility_bill_path',
            'bank_statement' => 'bank_statement_path',
            'employment_letter' => 'employment_letter_path',
            'office_id_card' => 'office_id_card_path',
            'pay_slip' => 'pay_slip_path',
            'business_bank_statement' => 'business_bank_statement_path',
            'cac_documents' => 'cac_documents_path',
            'cac_certificate' => 'cac_certificate_path',
            'cac_form2' => 'cac_form2_path',
            'cac_form7' => 'cac_form7_path',
        ];
    }
}
