<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use Lw5_2\Factories\CustomChocolateFactory;

echo "=== Запуск шоколадной фабрики ===\n\n";

$factory = new CustomChocolateFactory();

$factory->orderSnack('milk');
$factory->orderSnack('dark');
$factory->orderSnack('white');

echo "=== Фабрика завершила работу ===\n";