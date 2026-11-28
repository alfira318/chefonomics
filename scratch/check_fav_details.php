<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\FavoritResep;

foreach(FavoritResep::with(['user', 'resep'])->get() as $f) {
    echo "User " . $f->user_id . " (" . $f->user?->name . ") favorited Resep " . $f->resep_id . " (" . $f->resep?->judul_resep . ")" . PHP_EOL;
}
