<?php

require_once __DIR__ . '/../src/Instrument.php';
require_once __DIR__ . '/../src/Guitar.php';
require_once __DIR__ . '/../src/Drums.php';
require_once __DIR__ . '/../src/Piano.php';
require_once __DIR__ . '/../src/InstrumentPlayer.php';

$player = new InstrumentPlayer();

$testInstruments = [
    'Guitar' => new Guitar(),
    'Drums' => new Drums(),
    'Piano' => new Piano(),
];

foreach ($testInstruments as $name => $instrument) {
    echo "Testing: {$name}\n";
    $player->play($instrument);
    echo "\n";
}


?>