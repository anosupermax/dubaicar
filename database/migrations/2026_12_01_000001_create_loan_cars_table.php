<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loan_cars', function (Blueprint $table) {
            $table->id();
            $table->string('make', 100);
            $table->string('model', 100);
            $table->unsignedSmallInteger('year')->nullable();
            $table->string('color', 50)->nullable();
            $table->string('mileage', 50)->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('price_kobo');
            $table->string('image_path');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::table('loan_applications', function (Blueprint $table) {
            $table->foreignId('loan_car_id')->nullable()->after('car_interest')->constrained('loan_cars')->nullOnDelete();
            $table->unsignedBigInteger('loan_car_price_kobo')->nullable()->after('loan_car_id');
        });
    }

    public function down(): void
    {
        Schema::table('loan_applications', function (Blueprint $table) {
            $table->dropConstrainedForeignId('loan_car_id');
            $table->dropColumn('loan_car_price_kobo');
        });

        Schema::dropIfExists('loan_cars');
    }
};
