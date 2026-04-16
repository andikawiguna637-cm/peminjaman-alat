<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('users:create-default', function () {
    $this->call(\App\Console\Commands\CreateDefaultUsers::class);
})->purpose('Create default users for the application');

Artisan::command('auth:debug', function () {
    $this->call(\App\Console\Commands\DebugAuth::class);
})->purpose('Debug authentication issues and create test users');

Artisan::command('login:fix', function () {
    $this->call(\App\Console\Commands\FixLogin::class);
})->purpose('Fix login issues by creating users and verifying setup');

Artisan::command('debug:deep', function () {
    $this->call(\App\Console\Commands\DeepDebug::class);
})->purpose('Deep debugging for login issues');
