<?php
// Since TravianZ's addAttack has the signature:
// function addAttack($vid, $t1, $t2, $t3, $t4, $t5, $t6, $t7, $t8, $t9, $t10, $t11, $type, $ctar1, $ctar2, $spy,$b1=0,$b2=0,$b3=0,$b4=0,$b5=0,$b6=0,$b7=0,$b8=0)
// and it currently calls:
// wave 1:
// $ref = $database->addAttack($row['wref'], 0, $units[0][0], $units[0][1], 0, $units[0][2], $units[0][3], $units[0][4], $units[0][5], 0, 0, 0, 3, 0, 0, 0, 0, 20, 20, 0, 20, 20, 20, 20);
// So the mapping in the hardcoded array:
// $units[0][0] = t2 (Thorned Warrior)
// $units[0][1] = t3 (Guardsman)
// $units[0][2] = t5 (Axerider)
// $units[0][3] = t6 (Natarian Knight)
// $units[0][4] = t7 (War Elephant)
// $units[0][5] = t8 (Ballista)

// In real Travian, Natar WW attacks have a formula based on top 100 offensive players.
// Is it better to use `apall` (Attack Points All) to estimate the total server attack power, and distribute it?
// Let's look at `GameEngine/Automation.php:503` again.
// The comment says "TODO: get the algo from the real travian with the 100 biggest offs".
// Since we don't have "the real travian with the 100 biggest offs", the accepted community fix for this (since real travian formulas are hidden) is to compute a dynamic scaling.
// Wait, we DO have the data for the 100 biggest offs!
// In the database, we can simply query `SELECT SUM(apall) FROM (SELECT apall FROM %PREFIX%users WHERE tribe <= 3 AND access < 8 ORDER BY apall DESC LIMIT 100) AS top100`
