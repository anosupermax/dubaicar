<?php

use App\Models\KycVerification;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('dcc:payment-reminders')->dailyAt('08:00');
Schedule::command('model:prune', ['--model' => [KycVerification::class]])->dailyAt('02:30');
