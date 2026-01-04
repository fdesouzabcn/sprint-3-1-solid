<?php

declare(strict_types=1);

// Load dependencies
require_once __DIR__ . '/../src/Movement.php';
require_once __DIR__ . '/../src/Combat.php';
require_once __DIR__ . '/../src/Character.php';

echo "=== Testing Character Creation ===\n";
$testCharacter = new Character("Flavio");
echo "Character: " . $testCharacter->getName() . "\n";

echo "\n=== Testing Movement ===\n";
$testCharacter->move();


echo "\n=== Testing Combat ===\n";
$testCharacter->attack();
