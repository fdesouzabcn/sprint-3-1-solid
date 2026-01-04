<?php

declare(strict_types=1);

class Character
{
    private Movement $movement;
    private Combat $combat;

    public function __construct(
        private string $name
    ) {
        $this->movement = new Movement();
        $this->combat = new Combat();
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function move(): void
    {
        $this->movement->move();
    }

    public function attack(): void
    {
        $this->combat->attack();
    }
}

?>