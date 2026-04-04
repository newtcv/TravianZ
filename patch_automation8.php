<?php
$level = 50;

// Proportions calculated from level 50 historical data
$w1_props = ['t2' => 0.119, 't3' => 0.126, 't5' => 0.295, 't6' => 0.457, 't7' => 0.002, 't8' => 0];
$w2_props = ['t2' => 0.067, 't3' => 0, 't5' => 0.453, 't6' => 0.300, 't7' => 0.099, 't8' => 0.081];

// Crop fraction between waves
$w1_fraction = 0.957;
$w2_fraction = 0.043;

$avg_off_crop = 75000; // Simulated
$total_crop = $avg_off_crop * ($level / 100);

$w1_crop = $total_crop * $w1_fraction;
$w2_crop = $total_crop * $w2_fraction;

// Calculate Wave 1 Units
$w1_t2 = round(($w1_crop * $w1_props['t2']) / 1); // Crop consumption = 1
$w1_t3 = round(($w1_crop * $w1_props['t3']) / 1); // Crop consumption = 1
$w1_t5 = round(($w1_crop * $w1_props['t5']) / 2); // Crop consumption = 2
$w1_t6 = round(($w1_crop * $w1_props['t6']) / 3); // Crop consumption = 3
$w1_t7 = round(($w1_crop * $w1_props['t7']) / 4); // Crop consumption = 4
$w1_t8 = 0;

// Calculate Wave 2 Units
$w2_t2 = round(($w2_crop * $w2_props['t2']) / 1);
$w2_t3 = 0;
$w2_t5 = round(($w2_crop * $w2_props['t5']) / 2);
$w2_t6 = round(($w2_crop * $w2_props['t6']) / 3);
$w2_t7 = round(($w2_crop * $w2_props['t7']) / 4);
$w2_t8 = round(($w2_crop * $w2_props['t8']) / 5);

echo "Wave 1: $w1_t2, $w1_t3, $w1_t5, $w1_t6, $w1_t7, $w1_t8\n";
echo "Wave 2: $w2_t2, $w2_t3, $w2_t5, $w2_t6, $w2_t7, $w2_t8\n";
