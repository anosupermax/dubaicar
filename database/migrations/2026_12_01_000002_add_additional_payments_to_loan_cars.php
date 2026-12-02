<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('loan_cars', function (Blueprint $table) {
            $table->json('additional_payments')->nullable()->after('image_path');
        });
    }

    public function down(): void
    {
        Schema::table('loan_cars', function (Blueprint $table) {
            $table->dropColumn('additional_payments');
        });
    }
};
