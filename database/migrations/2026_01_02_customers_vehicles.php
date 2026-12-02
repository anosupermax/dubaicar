<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('phone')->index();
            $table->string('email')->nullable()->index();
            $table->text('address')->nullable();
            $table->string('state')->nullable();
            $table->string('lga')->nullable();
            $table->string('id_type')->nullable();
            $table->string('id_number')->nullable();
            $table->string('id_document_path')->nullable();
            $table->string('proof_of_address_path')->nullable();
            $table->string('guarantor_name')->nullable();
            $table->string('guarantor_phone')->nullable();
            $table->text('guarantor_address')->nullable();
            $table->string('guarantor_id_path')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('customer_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('file_path');
            $table->string('original_name')->nullable();
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('plate_number')->index();
            $table->string('vin')->nullable()->index();
            $table->string('make');
            $table->string('model');
            $table->integer('year');
            $table->string('vehicle_type')->nullable();
            $table->string('color')->nullable();
            $table->string('mileage')->nullable();
            $table->string('fuel_level')->nullable();
            $table->string('transmission')->nullable();
            $table->string('engine')->nullable();
            $table->text('condition')->nullable();
            $table->text('accident_history')->nullable();
            $table->text('previous_repairs')->nullable();
            $table->text('notes')->nullable();
            $table->string('status')->default('Active');
            $table->boolean('for_sale')->default(false);
            $table->unsignedBigInteger('sale_price_kobo')->default(0);
            $table->timestamps();
        });

        Schema::create('vehicle_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('job_card_id')->nullable();
            $table->string('plate_number');
            $table->string('chassis_number')->nullable();
            $table->string('mileage')->nullable();
            $table->string('fuel_level')->nullable();
            $table->string('car_make');
            $table->string('car_model');
            $table->integer('car_year')->nullable();
            $table->string('car_color')->nullable();
            $table->text('accident_history')->nullable();
            $table->string('spare_tyre')->nullable();
            $table->string('jack')->nullable();
            $table->string('wheel_spanner')->nullable();
            $table->string('body_condition')->nullable();
            $table->text('dents')->nullable();
            $table->text('scratches')->nullable();
            $table->text('existing_damage')->nullable();
            $table->text('customer_complaint');
            $table->foreignId('inspected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('vehicle_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vehicle_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('inspection_id')->nullable()->constrained('vehicle_inspections')->nullOnDelete();
            $table->unsignedBigInteger('job_card_id')->nullable();
            $table->unsignedBigInteger('return_job_id')->nullable();
            $table->string('type')->default('general');
            $table->string('file_path');
            $table->string('caption')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_photos');
        Schema::dropIfExists('vehicle_inspections');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('customer_documents');
        Schema::dropIfExists('customers');
    }
};
