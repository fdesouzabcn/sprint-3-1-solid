<?php

declare(strict_types=1);

class OlympicGames
{
    public function __construct(
        private AthletesData $athletesData,
        private EventsData $eventsData,
        private ResultsData $resultsData,
        private ResultsPrinter $resultsPrinter,

    ){}

    public function processOlympicData( array $athletesData, array $eventsData, array $resultsData): void {
    
        foreach ($athletesData as $athlete)
        {
            $this->athletesData->addAthlete($athlete['name'], $athlete['country']);
        }

        foreach ($eventsData as $event) {
            $this->eventsData->addEvent($event['event'], $event['date']);
        }

        foreach ($resultsData as $result) {
            $this->resultsData->addResult($result['athlete'], $result['event'],$result['medal']);
        }
  
        $this->resultsPrinter->printResults(
            $this->eventsData->getEvents(),
            $this->resultsData->getResults()
        );
    }
}