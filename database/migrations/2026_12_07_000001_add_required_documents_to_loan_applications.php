<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->string('employment_letter_path')->nullable()->after('office_address');
            $table->string('office_id_card_path')->nullable()->after('employment_letter_path');
            $table->string('business_bank_statement_path')->nullable()->after('bank_statement_path');
            $table->string('cac_certificate_path')->nullable()->after('cac_documents_path');
            $table->string('cac_form2_path')->nullable()->after('cac_certificate_path');
            $table->string('cac_form7_path')->nullable()->after('cac_form2_path');
        });
    }

    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropColumn([
                'employment_letter_path',
                'office_id_card_path',
                'business_bank_statement_path',
                'cac_certificate_path',
                'cac_form2_path',
                'cac_form7_path',
            ]);
        });
    }
};
