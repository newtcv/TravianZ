<?php
// How do we distribute the total offensive crop among Natar units?
// If we have `$avg_off_crop = 100000`, how do we compute wave 1 and wave 2?
// We need domain knowledge!
// "The Natar attack force at level X is equal to a fraction of the top 100 biggest offs."
// What fraction?
// Let's use the empirical data to find the fraction!
// Let's assume L=50, average off = 100k (typical for 1x speed at mid game).
// Empirical troops at L=50:
// Wave 1: 8522 (t2) + 9038 (t3) + 10551*3 (t5) + 10883*4 (t6) + 35*3 (t7) = 8522 + 9038 + 31653 + 43532 + 105 = 92850 crop.
// Wave 2: 224 + 757*3 + 335*4 + 83*3 + 54*6 = 224 + 2271 + 1340 + 249 + 324 = 4408 crop.
// Total crop = ~97k.
// So the Natar force crop consumption is exactly matching the top 100 average off?
// Actually, it is known that Natar WW attack strength = Average of top 100 offs!
// Let's check this hypothesis!
