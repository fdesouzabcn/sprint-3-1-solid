<?php

declare(strict_types=1);

// Manual class loading (simple approach for small projects)
require_once __DIR__ . '/src/Movement.php';
require_once __DIR__ . '/src/Combat.php';
require_once __DIR__ . '/src/Character.php';

// Usage example
$ranger = new Character("Flavio");
echo "Character: " . $ranger->getName() . "\n";
$ranger->move();
$ranger->attack();

echo "\n--- Another character ---\n";

$elf = new Character("Teo");
echo "Character: " . $elf->getName() . "\n";
$elf->move();
$elf->attack();

?>
