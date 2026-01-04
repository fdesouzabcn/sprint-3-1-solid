<?php

declare(strict_types=1);

require_once 'InterfaceMachine.php';
require_once 'InterfaceWashable.php';

class WashingMachine implements IMachine, IWashable
{
    public function turnOn(): void
    {
        echo "Washing machine on\n";
    }

    public function turnOff(): void
    {
        echo "Washing machine off\n";
    }

    public function wash(): void
    {
        echo "Washing clothes\n";
    }
    
}

?>