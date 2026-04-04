<?php
// "Natar WW attack strength = Average of top 100 offs"
// This is EXACTLY the domain knowledge we needed!
// "TODO: get the algo from the real travian with the 100 biggest offs"
// So the algorithm is:
// 1. Calculate the average offensive crop consumption of the top 100 players.
// 2. Distribute this total crop into Natar units.
// But the ratio of units changes slightly. Let's look at the distribution of crop in Wave 1.
$data = [
    5 => [[3412, 2814, 4156, 3553, 9, 0], [35, 0, 77, 33, 17, 10]],
    50 => [[8522, 9038, 10551, 10883, 35, 0], [224, 0, 757, 335, 83, 54]],
    99 => [[36251, 40861, 45089, 48714, 165, 0], [872, 0, 3025, 1338, 317, 208]]
];

foreach ($data as $level => $waves) {
    // Wave 1
    $w1 = $waves[0];
    $c1 = $w1[0]*1 + $w1[1]*1 + $w1[2]*2 + $w1[3]*3 + $w1[4]*3 + $w1[5]*6; // Natar crop: t2(1), t3(1), t5(2), t6(3), t7(5?), t8(3)?
    // Wait, let's check Natar crop consumptions in unitdata.php
}
