<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inspection_letters', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 40)->unique();
            $table->string('car_name');
            $table->string('vin')->nullable();
            $table->string('rating', 100);
            $table->decimal('car_price', 15, 2);
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->string('customer_email')->nullable();
            $table->string('car_photo_path');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inspection_letters');
    }
};
