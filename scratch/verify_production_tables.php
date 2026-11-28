<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$tables = ['productions', 'production_distributions', 'production_expenses'];

foreach ($tables as $table) {
    echo "=====================================" . PHP_EOL;
    echo "TABEL: " . $table . " (Exists: " . (Schema::hasTable($table) ? 'YES' : 'NO') . ")" . PHP_EOL;
    echo "=====================================" . PHP_EOL;
    
    // Columns
    $columns = DB::select("DESCRIBE `{$table}`");
    echo "KOLOM:" . PHP_EOL;
    foreach ($columns as $col) {
        echo " - " . str_pad($col->Field, 20) . " | " . str_pad($col->Type, 18) . " | Null: " . str_pad($col->Null, 4) . " | Key: " . str_pad($col->Key, 4) . " | Default: " . ($col->Default ?? 'NULL') . PHP_EOL;
    }
    
    // Foreign Keys
    $fks = DB::select("
        SELECT 
            COLUMN_NAME, 
            REFERENCED_TABLE_NAME, 
            REFERENCED_COLUMN_NAME, 
            CONSTRAINT_NAME 
        FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
        WHERE TABLE_SCHEMA = DATABASE() 
          AND TABLE_NAME = '{$table}' 
          AND REFERENCED_TABLE_NAME IS NOT NULL
    ");
    echo "FOREIGN KEYS:" . PHP_EOL;
    foreach ($fks as $fk) {
        echo " - {$fk->COLUMN_NAME} -> {$fk->REFERENCED_TABLE_NAME}.{$fk->REFERENCED_COLUMN_NAME} ({$fk->CONSTRAINT_NAME})" . PHP_EOL;
    }
    echo PHP_EOL;
}
