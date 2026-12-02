<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_reports', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('inspection_date');
            $table->string('customer_name');
            $table->string('customer_phone')->nullable();
            $table->string('vehicle_make');
            $table->string('vehicle_model');
            $table->string('vehicle_trim')->nullable();
            $table->string('vehicle_year', 10)->nullable();
            $table->string('vin')->nullable();
            $table->string('plate_number')->nullable()->index();
            $table->string('mileage')->nullable();
            $table->string('transmission')->nullable();
            $table->string('vehicle_condition')->nullable();
            $table->string('powertrain')->nullable();
            $table->decimal('quality_rating', 2, 1);
            $table->string('quality_label');
            $table->string('recommendation');
            $table->json('vehicle_history');
            $table->json('checklist');
            $table->text('obd_report_url')->nullable();
            $table->text('key_issues')->nullable();
            $table->json('accessories');
            $table->json('fluid_levels');
            $table->json('photos')->nullable();
            $table->string('inspector_name');
            $table->string('inspector_signature')->nullable();
            $table->string('customer_acceptance_name')->nullable();
            $table->boolean('customer_accepted')->default(false);
            $table->boolean('inspector_declaration')->default(false);
            $table->boolean('accuracy_confirmed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_reports');
    }
};
