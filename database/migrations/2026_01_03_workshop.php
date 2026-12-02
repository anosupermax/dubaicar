<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('technicians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('specialization')->nullable();
            $table->date('employment_date')->nullable();
            $table->string('status')->default('Active');
            $table->timestamps();
        });

        Schema::create('job_cards', function (Blueprint $table) {
            $table->id();
            $table->string('job_card_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->string('plate_number')->index();
            $table->foreignId('technician_id')->nullable()->constrained('technicians')->nullOnDelete();
            $table->foreignId('workshop_manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('service_adviser_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('date_in');
            $table->date('expected_delivery')->nullable();
            $table->date('actual_delivery')->nullable();
            $table->string('mileage')->nullable();
            $table->string('fuel_level')->nullable();
            $table->text('customer_complaint');
            $table->text('diagnosis')->nullable();
            $table->text('scanner_result')->nullable();
            $table->text('recommended_work')->nullable();
            $table->text('approved_work')->nullable();
            $table->unsignedBigInteger('estimated_cost_kobo')->default(0);
            $table->unsignedBigInteger('final_cost_kobo')->default(0);
            $table->string('status')->default('Received')->index();
            $table->string('ac_temp_before')->nullable();
            $table->string('ac_temp_after')->nullable();
            $table->string('ac_test_method')->nullable();
            $table->boolean('test_drive_done')->default(false);
            $table->text('test_drive_notes')->nullable();
            $table->timestamp('qc_completed_at')->nullable();
            $table->foreignId('qc_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('qc_notes')->nullable();
            $table->json('delivery_checklist')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_return')->default(false);
            $table->foreignId('parent_job_card_id')->nullable()->constrained('job_cards')->nullOnDelete();
            $table->boolean('is_warranty_job')->default(false);
            $table->timestamps();
            $table->index('job_card_number');
        });

        Schema::create('job_card_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_card_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('part_id')->nullable();
            $table->string('description');
            $table->integer('quantity')->default(1);
            $table->unsignedBigInteger('unit_price_kobo')->default(0);
            $table->unsignedBigInteger('total_kobo')->default(0);
            $table->string('type')->default('part');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_card_items');
        Schema::dropIfExists('job_cards');
        Schema::dropIfExists('technicians');
    }
};
