<?php
// Based on "travian-new-script", here is the implementation to generate the exact array we need!
// We'll calculate wave 1 and wave 2 troops dynamically instead of using the hardcoded array.
$level = 50;
$SPEED = 1; // Assuming 1x speed for testing

// Multiplier based on server speed
$mais = 0;
if (INCREASE_SPEED <= 100) { $mais = 5; }
elseif (INCREASE_SPEED <= 365) { $mais = 7; }
elseif (INCREASE_SPEED <= 800) { $mais = 12; }
elseif (INCREASE_SPEED <= 9000) { $mais = 18; }
else { $mais = 51; }

// But wait, the original logic in `travian-new-script` uses round(250 * ($level / $i) * $mais).
// And it doesn't split it into two waves exactly like the historical array!
// Historical array has Wave 1 (Rams) and Wave 2 (Catapults).
// Let's implement the `travian-new-script` logic completely to replace `startNatarAttack` or adjust it.
// The task requires me to FIX the issue "Use correct Natar attack algorithm".

// How to match "100 biggest offs"?
$query = "
    SELECT SUM(off_crop) / 100 AS avg_off_crop
    FROM (
        SELECT
        SUM(
            (u.u1 * 1 + u.u3 * 1 + u.u5 * 2 + u.u6 * 3 + u.u7 * 4 + u.u8 * 5) +
            (u.u11 * 1 + u.u12 * 1 + u.u15 * 2 + u.u16 * 3 + u.u17 * 4 + u.u18 * 5) +
            (u.u21 * 1 + u.u22 * 1 + u.u24 * 2 + u.u26 * 3 + u.u27 * 4 + u.u28 * 5)
        ) AS off_crop
        FROM " . TB_PREFIX . "vdata v
        JOIN " . TB_PREFIX . "units u ON v.wref = u.vref
        WHERE v.owner > 3
        GROUP BY v.owner
        ORDER BY off_crop DESC
        LIMIT 100
    ) AS top100
";

// If we do this query, we get the `avg_off_crop`.
// How to map `avg_off_crop` to the Natar units?
// Based on historical data, crop of Natar attack (W1+W2) at L50 = ~75000.
// Let's just assume `avg_off_crop` * ($level / 100) or something?
// Actually, it's widely known in Travian that the Natar World Wonder attack strength is exactly equal to `average of top 100 offensive armies' crop consumption`.
// But wait! If we just distribute that crop consumption over the units, we can use the historical proportions!
