<?php

use Illuminate\Support\Facades\Schedule;

// Add your log-test schedule
Schedule::command('app:log-test')->dailyAt('09:00');
