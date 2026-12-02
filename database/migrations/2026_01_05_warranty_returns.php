<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warranties', function (Blueprint $table) {
            $table->id();
            $table->string('warranty_number')->unique()->index();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_card_id')->constrained('job_cards')->cascadeOnDelete();
            $table->text('repair_description');
            $table->string('covered_component');
            $table->date('start_date');
            $table->date('expiry_date')->index();
            $table->string('status')->default('Active')->index();
            $table->text('terms')->nullable();
            $table->foreignId('activated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('warranty_claims', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warranty_id')->constrained()->cascadeOnDelete();
            $table->string('warranty_number')->index();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('original_job_card_id')->constrained('job_cards');
            $table->foreignId('return_job_card_id')->nullable()->constrained('job_cards')->nullOnDelete();
            $table->text('complaint');
            $table->text('diagnosis')->nullable();
            $table->foreignId('technician_id')->nullable()->constrained('technicians')->nullOnDelete();
            $table->string('cause')->nullable();
            $table->text('decision')->nullable();
            $table->unsignedBigInteger('cost_kobo')->default(0);
            $table->string('status')->default('Open');
            $table->timestamps();
        });

        Schema::create('return_jobs', function (Blueprint $table) {
            $table->id();
            $table->string('return_number')->unique();
            $table->foreignId('original_job_card_id')->constrained('job_cards');
            $table->foreignId('new_job_card_id')->nullable()->constrained('job_cards')->nullOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->date('return_date');
            $table->string('new_mileage')->nullable();
            $table->string('fuel_level')->nullable();
            $table->text('new_damage')->nullable();
            $table->text('customer_complaint');
            $table->text('original_complaint')->nullable();
            $table->text('new_diagnosis')->nullable();
            $table->string('cause')->nullable();
            $table->text('cause_explanation')->nullable();
            $table->text('manager_explanation')->nullable();
            $table->text('technician_explanation')->nullable();
            $table->text('decision')->nullable();
            $table->foreignId('decision_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decision_at')->nullable();
            $table->unsignedBigInteger('cost_kobo')->default(0);
            $table->string('who_pays')->nullable();
            $table->string('status')->default('Open');
            $table->timestamps();
        });

        Schema::create('return_job_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('return_job_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('file_path');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->string('dispute_number')->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('return_job_id')->nullable()->constrained('return_jobs')->nullOnDelete();
            $table->foreignId('job_card_id')->nullable()->constrained('job_cards')->nullOnDelete();
            $table->json('parties')->nullable();
            $table->text('description');
            $table->string('status')->default('Open');
            $table->text('resolution')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('dispute_evidence', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dispute_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('file_path');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispute_evidence');
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('return_job_evidence');
        Schema::dropIfExists('return_jobs');
        Schema::dropIfExists('warranty_claims');
        Schema::dropIfExists('warranties');
    }
};
