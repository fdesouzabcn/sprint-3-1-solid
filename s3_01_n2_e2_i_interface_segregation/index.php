<?php
// index.php

require_once 'src/ElectricHeater.php';
require_once 'src/WashingMachine.php';

$heater = new ElectricHeater();
$washer = new WashingMachine();

echo "=== Testing Electric Heater ===\n";
$heater->turnOn();
$heater->heat();
$heater->turnOff();

echo "\n=== Testing Washing Machine ===\n";
$washer->turnOn();
$washer->wash();
$washer->turnOff();