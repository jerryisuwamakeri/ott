<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('subscriptions:renewal-reminders')->dailyAt('08:00');
Schedule::command('products:check-low-stock')->hourly();
Schedule::command('users:update-spam-scores')->dailyAt('03:00');
