<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('queue:work --stop-when-empty')->everyMinute()->withoutOverlapping();
Schedule::command('orders:process-lifecycle')->hourly();
Schedule::command('seo:sitemap')->dailyAt('03:00');
Schedule::command('backup:run --only-db')->dailyAt('02:00');
Schedule::command('backup:run')->weeklyOn(0, '02:30');
Schedule::command('backup:clean')->dailyAt('03:30');
