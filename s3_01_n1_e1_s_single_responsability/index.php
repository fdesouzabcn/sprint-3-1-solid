<?php

declare(strict_types=1);

require_once __DIR__ . '/src/AthletesData.php';
require_once __DIR__ . '/src/EventsData.php';
require_once __DIR__ . '/src/ResultsData.php';
require_once __DIR__ . '/src/ResultsPrinter.php';
require_once __DIR__ . '/src/OlympicGames.php';


$athletesData = new AthletesData();
$eventsData = new EventsData();
$resultsData = new ResultsData();
$resultsPrinter =  new ResultsPrinter();


$olympics = new OlympicGames(
    $athletesData,
    $eventsData,
    $resultsData,
    $resultsPrinter
);

$athletesData = [
    ['name' => 'Usain Bolt', 'country' => 'Jamaica'],
    ['name' => 'Michael Phelps', 'country' => 'USA']
];

$eventsData = [
    ['event' => '100m Sprint', 'date' => '2024-08-01'],
    ['event' => 'Swimming', 'date' => '2024-08-02']
];

$resultsData = [
    ['athlete' => 'Usain Bolt', 'event' => '100m Sprint', 'medal' => 'Gold'],
    ['athlete' => 'Michael Phelps', 'event' => 'Swimming', 'medal' => 'Gold']
];

$olympics->processOlympicData($athletesData, $eventsData, $resultsData);
