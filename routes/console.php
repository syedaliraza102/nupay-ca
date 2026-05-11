<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;


Artisan::command('schedule:schools-sync', function () {
    $this->call('schools:sync-students');
})->everyFiveMinutes()->withoutOverlapping();

Artisan::command('schedule:transactions-retry', function () {
    $this->call('transactions:retry-link');
})->hourly();

Artisan::command('schedule:bank-statements', function () {
    $this->call('banks:fetch-statements');
})->everyFiveMinutes()->withoutOverlapping();

Artisan::command('schedule:cleanup-invoice-exports', function () {
    $this->call('invoices:cleanup-bulk-exports');
})->daily();

Artisan::command('schedule:smile-status-check', function () {
    $this->call('payments:smile-check-status');
})->everyTwoMinutes()->withoutOverlapping();
