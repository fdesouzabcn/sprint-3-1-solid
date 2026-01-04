<?php

declare(strict_types=1);

require_once 'InterfaceMachine.php';
require_once 'InterfaceHeatable.php';

class ElectricHeater implements IMachine, IHeatable
{
    public function turnOn(): void
    {
        echo "Heater on\n";
    }

    public function turnOff(): void
    {
        echo "Heater off\n";
    }

    public function heat(): void
    {
        echo "Heating the room\n";
    }
    
}

?>