<?php

declare(strict_types=1);

namespace Lw5_2\Factories;

use Lw5_1\ChocolateFactory;
use Lw5_1\Snack;
use Lw5_1\Snacks\MilkChocolateSnack;
use Lw5_1\Snacks\DarkChocolateSnack;
use Lw5_2\Snacks\WhiteChocolateSnack;

class CustomChocolateFactory extends ChocolateFactory
{
    public function createSnack(string $type): Snack
    {
        switch ($type) {
            case 'milk':
                return new MilkChocolateSnack();
            case 'dark':
                return new DarkChocolateSnack();
            case 'white':
                return new WhiteChocolateSnack();
            default:
                return parent::createSnack($type);
        }
    }
}