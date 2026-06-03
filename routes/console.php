<?php

use App\Jobs\CheckLowStockJob;
use Illuminate\Support\Facades\Schedule;

Schedule::job(new CheckLowStockJob)->hourly();
