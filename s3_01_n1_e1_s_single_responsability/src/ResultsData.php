<?php

declare(strict_types=1);

class ResultsData
{
    private array $results = [];

    public function addResult(string $athlete, string $event, string $medal): void
    {
        $this->results[] = [
            'athlete' => $athlete,
            'event' => $event,
            'medal' => $medal,
        ];
    }

    public function getResults(): array
    {
        return $this->results;
    }
}
