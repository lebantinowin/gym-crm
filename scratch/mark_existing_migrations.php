<?php
require __DIR__.'/../vendor/autoload.php';
$app = require __DIR__.'/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use Illuminate\Support\Facades\DB;

foreach (glob(database_path('migrations/*.php')) as $file) {
    $name = basename($file, '.php');
    if (str_contains($name, 'system_settings')) {
        continue;
    }

    DB::table('migrations')->insertOrIgnore([
        'migration' => $name,
        'batch' => 1,
    ]);
}
