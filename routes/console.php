<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('tenants:check-trials')->daily();
Schedule::command('deals:send-follow-ups')->hourly();
Schedule::command('deals:run-automations')->dailyAt('09:00');
Schedule::command('ai:analyze-deals')->dailyAt('08:30');
