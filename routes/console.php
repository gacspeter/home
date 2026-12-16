<?php

use Illuminate\Foundation\Inspiring;
use App\Models\User;
use App\Support\PortfolioCsv;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('user:create', function () {
    $username = trim((string) $this->ask('Felhasználónév'));
    if ($username === '' || strlen($username) > 64 || ! preg_match('/\A[a-z0-9_-]+\z/', $username)) {
        $this->error('Csak kisbetű, szám, kötőjel és aláhúzás használható (max. 64 karakter).');

        return 1;
    }

    $name = trim((string) $this->ask('Megjelenített név'));
    if ($name === '' || strlen($name) > 255) {
        $this->error('A megjelenített név kötelező és legfeljebb 255 karakter lehet.');

        return 1;
    }

    $password = (string) $this->secret('Jelszó');
    if (strlen($password) < 12 || strlen($password) > 72) {
        $this->error('A jelszónak 12–72 bájt hosszúnak kell lennie.');

        return 1;
    }

    if ($password !== (string) $this->secret('Jelszó újra')) {
        $this->error('A két jelszó nem egyezik.');

        return 1;
    }

    if (User::where('username', $username)->exists()) {
        $this->error('Ez a felhasználónév már foglalt.');

        return 1;
    }

    User::create(['username' => $username, 'name' => $name, 'password' => $password]);
    $this->info('A felhasználó létrejött.');

    return 0;
})->purpose('Create a local user account');

Artisan::command('portfolio:import {username}', function () {
    $user = User::where('username', $this->argument('username'))->first();
    if ($user === null) {
        $this->error('A felhasználó nem található.');

        return 1;
    }

    $csv = stream_get_contents(STDIN, 2_000_001);
    if ($csv === false || ! PortfolioCsv::isValid($csv)) {
        $this->error('A CSV érvénytelen vagy túl nagy.');

        return 1;
    }

    $inserted = DB::table('portfolios')->insertOrIgnore([
        'user_id' => $user->id,
        'csv' => $csv,
        'revision' => 1,
    ]);

    if ($inserted !== 1) {
        $this->error('Ehhez a felhasználóhoz már tartozik portfólió; az import nem írta felül.');

        return 1;
    }

    $this->info('A portfólió importálva.');

    return 0;
})->purpose('Import a CSV into an empty user portfolio');
