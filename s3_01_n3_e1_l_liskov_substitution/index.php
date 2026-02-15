<?php

declare(strict_types=1);

require_once 'src/Character.php';
require_once 'src/Ghost.php';

function doMove(Movement $entity): void
{
    $entity->move();
}


function doCombat(Combat $entity): void
{
    $entity->attack();
}


function doFullActivities(Movement $entity): void
{
    $entity->move();
    
    // Check if the entity can also attack
    if ($entity instanceof Combat) {
        $entity->attack();
    } else {
        echo "This entity cannot attack.\n";
    }
}

// Usage example

$kat = new Character();
// doMove($kat);        
// doCombat($kat);      
doFullActivities($kat);  

$casper = new Ghost();
// doMove($casper);          
doFullActivities($casper);   

?>