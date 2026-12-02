<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('bookings:expire')->everyFiveMinutes();
Schedule::command('documents:purge')->daily();
