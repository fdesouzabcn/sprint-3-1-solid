<?php

declare(strict_types=1);

require_once 'Movement.php';
require_once 'Combat.php';

class Character implements Movement, Combat
{

    public function move(): void
    {
        echo "The character moves forward.\n";
    }

    public function attack(): void
    {
        echo "The character attacks with a sword.\n";
    }
}

?>