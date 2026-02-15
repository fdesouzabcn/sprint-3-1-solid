<?php

declare(strict_types=1);

class EventsData
{
    private array $events = [];

    public function addEvent(string $event, string $date): void
    {
        $this->events[] = [
            'event' => $event,
            'date' => $date,
        ];
    }

    public function getEvents(): array
    {
        return $this->events;
    }
}