<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('job_cards', function (Blueprint $table) {
            $table->string('service_adviser_name')->nullable()->after('service_adviser_id');
            $table->string('service_assistant_name')->nullable()->after('service_adviser_name');
            $table->string('location')->nullable()->after('service_assistant_name');
            $table->string('day_work')->nullable()->after('location');
            $table->string('content')->nullable()->after('day_work');
            $table->string('extra')->nullable()->after('content');
        });
    }

    public function down(): void
    {
        Schema::table('job_cards', function (Blueprint $table) {
            $table->dropColumn([
                'service_adviser_name',
                'service_assistant_name',
                'location',
                'day_work',
                'content',
                'extra',
            ]);
        });
    }
};
