<?php

declare(strict_types=1);

require_once 'Movement.php';

class Ghost implements Movement
{

    public function move(): void
    {
        echo "The ghost floats silently.\n";
    }
}

?>