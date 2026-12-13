<?php

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

it('uses Asia/Kolkata as default application timezone', function () {
    expect(config('app.timezone'))->toBe('Asia/Kolkata');
});

it('creates and verifies a ledger backup', function () {
    $exitCode = Artisan::call('ledger:backup', ['--verify' => true]);

    expect($exitCode)->toBe(0);

    $backups = File::glob(storage_path('app/backups/ledger-backup-*.json'));
    expect($backups)->not->toBeEmpty();
});
