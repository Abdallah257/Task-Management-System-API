<?php

use App\Jobs\CheckOverdueTasksJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('tasks:check-overdue', function () {
    CheckOverdueTasksJob::dispatch();
    $this->info('Overdue tasks notification job dispatched successfully.');
})->purpose('Dispatch queue job to notify users of overdue tasks');

// Schedule job to run hourly
Schedule::job(new CheckOverdueTasksJob)->hourly();
