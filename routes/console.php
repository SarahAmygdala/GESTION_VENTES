<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('app:seed-if-empty', function () {
    if (User::query()->exists()) {
        $this->info('Base déjà initialisée, seeding ignoré.');

        return;
    }

    $this->call('db:seed', ['--force' => true]);
})->purpose('Seed la base de démo uniquement si elle est vide');
