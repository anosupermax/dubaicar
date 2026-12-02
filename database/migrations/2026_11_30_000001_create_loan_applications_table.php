<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->string('applicant_type');
            $table->string('full_name');
            $table->string('phone')->index();
            $table->string('email')->index();
            $table->date('dob')->nullable();
            $table->string('marital_status')->nullable();
            $table->string('nin', 20)->nullable();
            $table->string('bvn', 20)->nullable();
            $table->text('home_address')->nullable();
            $table->text('office_address')->nullable();
            $table->string('employer_name')->nullable();
            $table->string('job_title')->nullable();
            $table->decimal('net_monthly_income', 15, 2)->nullable();
            $table->string('car_interest');
            $table->string('next_of_kin_name')->nullable();
            $table->string('next_of_kin_phone')->nullable();
            $table->string('next_of_kin_email')->nullable();
            $table->string('next_of_kin_relationship')->nullable();
            $table->text('next_of_kin_address')->nullable();
            $table->string('passport_photo_path')->nullable();
            $table->string('id_document_path')->nullable();
            $table->string('utility_bill_path')->nullable();
            $table->string('bank_statement_path')->nullable();
            $table->string('pay_slip_path')->nullable();
            $table->string('cac_documents_path')->nullable();
            $table->string('status')->default('New')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loan_applications');
    }
};
