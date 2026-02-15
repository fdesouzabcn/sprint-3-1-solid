<?php

declare(strict_types=1);

class ResultsPrinter
{
    public function printResults(array $events, array $results): void
    {
        echo "Olympic Games Results:\n";

        foreach ($events as $event) {
            echo "Event: " . $event['event'] . " on " . $event['date'] . "\n";

            foreach ($results as $result) {
                if ($result['event'] === $event['event']) {
                    echo "- " . $result['athlete'] . " won " . $result['medal'] . "\n";
                }
            }
        }
    }
}
