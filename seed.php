<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/app/config/config.php';

use App\Services\Seeder;

$seeder = new Seeder();
$seeder->run();

echo "Seeding completed\n";
