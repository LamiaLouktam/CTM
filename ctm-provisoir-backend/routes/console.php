<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

//Commande artisan par défaut
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

//Ajout des tâches planifiées (cron)
Schedule::command('sync:offline-data')->everyMinute();

Schedule::call(function () {
    \Log::info("Tâche planifiée exécutée à " . now());
})->everyMinute();
