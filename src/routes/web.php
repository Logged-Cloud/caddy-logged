<?php

use Illuminate\Support\Facades\Route;
use LoggedCloud\CaddyStudio\Models\CaddyGraph;

Route::get('/', function () {
    // Ensure there is an active graph to edit · seed a small starter once.
    if (! CaddyGraph::query()->exists()) {
        \Database\Seeders\DemoGraphSeeder::seed();
    }

    return view('studio');
})->name('home');
