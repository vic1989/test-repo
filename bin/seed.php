<?php

declare(strict_types=1);

use App\Database;
use App\Seeder;

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/../config/config.php';

$seeder = new Seeder(
    Database::connect($config['db']),
    require __DIR__ . '/../database/seeds/data.php',
    __DIR__ . '/../public/uploads'
);

$seeder->run();

echo 'Данные загружены' . PHP_EOL;
