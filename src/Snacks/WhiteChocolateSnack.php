<?php

declare(strict_types=1);

namespace Lw5_2\Snacks;

use Lw5_1\Snack;

class WhiteChocolateSnack extends Snack
{
    public function __construct()
    {
        parent::__construct('Белый десерт', 'Белый шоколад', ['кокос', 'вафля']);
    }

    public function cut(): void
    {
        echo "Белый десерт нужно резать по вертикали на тонкие плитки.\n";
    }
}