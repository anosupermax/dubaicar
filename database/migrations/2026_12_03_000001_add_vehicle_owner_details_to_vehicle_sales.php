<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vehicle_sales', function (Blueprint $table) {
            $table->string('owner_full_name')->nullable();
            $table->string('owner_phone')->nullable();
            $table->text('owner_address')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('vehicle_sales', function (Blueprint $table) {
            $table->dropColumn(['owner_full_name', 'owner_phone', 'owner_address']);
        });
    }
};
