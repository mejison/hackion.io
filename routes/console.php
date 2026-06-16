<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:delete-expired-laboratory-instances')->everyMinute();
