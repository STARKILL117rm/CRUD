<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');
$kernel->bootstrap();

echo "=== DB Columns ===\n";
$cols = Illuminate\Support\Facades\Schema::getColumnListing('usuarios');
echo implode(', ', $cols) . "\n\n";

echo "=== Sample Data ===\n";
$first = App\Models\Usuario::first();
if ($first) {
    echo json_encode($first->toArray(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n";
} else {
    echo "No records found\n";
}

echo "\n=== Total Count ===\n";
echo App\Models\Usuario::count() . " records\n";
