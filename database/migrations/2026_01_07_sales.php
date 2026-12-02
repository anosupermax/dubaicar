<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehicle_sales', function (Blueprint $table) {
            $table->id();
            $table->string('stock_number')->unique();
            $table->string('make');
            $table->string('model');
            $table->integer('year')->nullable();
            $table->string('vin')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('color')->nullable();
            $table->string('mileage')->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_kobo');
            $table->unsignedBigInteger('deposit_kobo')->default(0);
            $table->unsignedBigInteger('balance_kobo')->default(0);
            $table->foreignId('buyer_customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('buyer_name')->nullable();
            $table->string('buyer_phone')->nullable();
            $table->unsignedBigInteger('sale_price_kobo')->nullable();
            $table->string('payment_status')->default('Unpaid');
            $table->string('sale_status')->default('Available');
            $table->date('sale_date')->nullable();
            $table->foreignId('sales_officer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->json('documents')->nullable();
            $table->timestamps();
        });

        Schema::create('vehicle_purchases', function (Blueprint $table) {
            $table->id();
            $table->string('seller_name');
            $table->string('seller_phone')->nullable();
            $table->string('make');
            $table->string('model');
            $table->integer('year')->nullable();
            $table->string('vin')->nullable();
            $table->string('plate_number')->nullable();
            $table->string('mileage')->nullable();
            $table->text('inspection_notes')->nullable();
            $table->unsignedBigInteger('offer_price_kobo')->default(0);
            $table->unsignedBigInteger('agreed_price_kobo')->default(0);
            $table->string('payment_status')->default('Pending');
            $table->string('ownership_documents_path')->nullable();
            $table->string('status')->default('Under Review');
            $table->timestamps();
        });

        Schema::create('vehicle_swaps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->text('customer_vehicle_desc');
            $table->unsignedBigInteger('customer_vehicle_value_kobo')->default(0);
            $table->text('dcc_vehicle_desc');
            $table->unsignedBigInteger('dcc_vehicle_value_kobo')->default(0);
            $table->bigInteger('difference_kobo')->default(0);
            $table->string('difference_paid_by')->nullable();
            $table->string('payment_status')->default('Pending');
            $table->string('documents_path')->nullable();
            $table->string('status')->default('Under Review');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_swaps');
        Schema::dropIfExists('vehicle_purchases');
        Schema::dropIfExists('vehicle_sales');
    }
};
