<?php
// Let's adapt the original logic to use dynamic algorithm based on INCREASE_SPEED.
// TravianZ uses 2 waves.
// We can define the $troops dynamically in startNatarAttack.
//
// wave 1: Pikeman, Thorned Warrior, Guardsman, Axerider, Natarian Knight, War Elephant (Ram) -> t1, t2, t3, t5, t6, t7
// Actually, wave 1 array has 6 elements: [t2, t3, t5, t6, t7, t8]
// And wave 2 array has 6 elements: [t2, t3, t5, t6, t7, t8]
// Wait, let's look at GameEngine/Automation.php:
// $ref = $database->addAttack($row['wref'], 0, $units[0][0], $units[0][1], 0, $units[0][2], $units[0][3], $units[0][4], $units[0][5], 0, 0, 0, 3, 0, 0, 0, 0, 20, 20, 0, 20, 20, 20, 20);
// This means:
// t1=0
// t2=$units[0][0]
// t3=$units[0][1]
// t4=0
// t5=$units[0][2]
// t6=$units[0][3]
// t7=$units[0][4]
// t8=$units[0][5]
// t9=0, t10=0, t11=0
// So: t2, t3, t5, t6, t7, t8
// In the other fork:
// $data['u'.$i] for $i=1..8. They use t1 to t8. But they map it to addAttack differently?
// Let's check db_MYSQL.php in the other fork.
