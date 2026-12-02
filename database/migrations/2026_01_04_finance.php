<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('financing_agreements', function (Blueprint $table) {
            $table->id();
            $table->string('agreement_number')->unique();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('job_card_id')->nullable()->constrained('job_cards')->nullOnDelete();
            $table->unsignedBigInteger('total_cost_kobo');
            $table->unsignedBigInteger('deposit_kobo');
            $table->unsignedBigInteger('balance_kobo');
            $table->unsignedBigInteger('monthly_amount_kobo');
            $table->date('start_date');
            $table->integer('duration_months')->default(12);
            $table->string('status')->default('Pending Approval')->index();
            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_phone')->nullable();
            $table->text('guarantor_address')->nullable();
            $table->string('agreement_document_path')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('financing_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financing_agreement_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->timestamps();
        });

        Schema::create('payment_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('financing_agreement_id')->constrained()->cascadeOnDelete();
            $table->integer('installment_number');
            $table->date('due_date')->index();
            $table->unsignedBigInteger('amount_kobo');
            $table->unsignedBigInteger('amount_paid_kobo')->default(0);
            $table->string('status')->default('Pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('receipt_number')->unique();
            $table->string('payment_reference')->unique()->index();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('job_card_id')->nullable()->constrained('job_cards')->nullOnDelete();
            $table->foreignId('financing_agreement_id')->nullable()->constrained('financing_agreements')->nullOnDelete();
            $table->foreignId('payment_schedule_id')->nullable()->constrained('payment_schedules')->nullOnDelete();
            $table->foreignId('vehicle_sale_id')->nullable();
            $table->string('payment_type');
            $table->unsignedBigInteger('amount_kobo');
            $table->string('payment_method');
            $table->date('payment_date');
            $table->foreignId('received_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status')->default('Confirmed');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('payment_reference');
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->date('expense_date');
            $table->string('category');
            $table->text('description');
            $table->unsignedBigInteger('amount_kobo');
            $table->string('payment_method')->default('Cash');
            $table->string('reference')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('receipt_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('payment_schedules');
        Schema::dropIfExists('financing_documents');
        Schema::dropIfExists('financing_agreements');
    }
};
