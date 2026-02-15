<?php

declare(strict_types=1);

class AthletesData
{
    private array $athletes = [];

    public function addAthlete(string $name, string $country): void
    {
        $this->athletes[] = [
            'name'    => $name,
            'country' => $country,
        ];
    }

    public function getAthletes(): array
    {
        return $this->athletes;
    }
}
