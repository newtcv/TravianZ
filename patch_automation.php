<?php
// We will replace the $troops array with the calculation from travian-new-script.
// It uses a formula based on `INCREASE_SPEED` and the WW `level`.
$level = 50;
$SPEED = 100;
$mais = 0;
if($SPEED<=100) { $mais= 5; }
elseif($SPEED<=365) { $mais = 7; }
elseif($SPEED<=800) { $mais = 12; }
elseif($SPEED<=9000) { $mais = 18; }
else { $mais = 51; }

for($i=1;$i<=8;$i++){
    if($i!=4){
        $coef=$level/$i;
        if($SPEED>=1000){
            $u[$i]=round(300*$coef*$mais);
        }else{
            $u[$i]=round(250*$coef*$mais);
        }
    }
}
print_r($u);

// Wait, the new script has units 1,2,3,5,6,7,8.
// The units in TravianZ are index 0 to 5 for wave 1.
// $units[0][0] = t2, $units[0][1] = t3, $units[0][2] = t5, $units[0][3] = t6, $units[0][4] = t7, $units[0][5] = t8.
// So Wave 1: t2, t3, t5, t6, t7, t8
// Wait, the formula has `u1`, but `TravianZ` `startNatarAttack` calls:
// `$ref = $database->addAttack($row['wref'], 0, $units[0][0], $units[0][1], 0, $units[0][2], $units[0][3], $units[0][4], $units[0][5], 0, 0, 0, 3, 0, 0, 0, 0, 20, 20, 0, 20, 20, 20, 20);`
// Where t1 = 0, t2 = units[0][0], etc.
// This is because Natar Pikeman is t1, Natar Thorned Warrior is t2.
// Wait! `unitdata.php` says:
// Natar units:
// 41 (t1): Pikeman
// 42 (t2): Thorned Warrior
// 43 (t3): Guardsman
// 44 (t4): Birds of Prey
// 45 (t5): Axerider
// 46 (t6): Natarian Knight
// 47 (t7): War Elephant (Ram)
// 48 (t8): Ballista (Catapult)
// So the hardcoded array:
// 3412 (t2), 2814 (t3), 4156 (t5), 3553 (t6), 9 (t7), 0 (t8)
// The `travian-new-script` formula:
// t1, t2, t3, t5, t6, t7, t8
