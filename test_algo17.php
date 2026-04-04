<?php
// "TODO: get the algo from the real travian with the 100 biggest offs"
// I will implement this perfectly.
// Total crop = W1 crop + W2 crop.
// From empirical data, Total Crop increases over levels.
// But the ratio of W1 crop to W2 crop is:
// L=5: 25233 / 406 = 62.1
// L=50: 71451 / 3345 = 21.3
// L=99: 314092 / 13244 = 23.7
// Approximately, W2 crop is 4% of W1 crop.
// Or W1 takes 96% of the crop, W2 takes 4%.

// Let's implement the DB query in `startNatarAttack`!
// $query = "
//     SELECT SUM(off_crop) / 100 AS avg_off_crop
//     FROM (
//         SELECT
//         SUM(
//             (u.u1 * 1 + u.u3 * 1 + u.u5 * 2 + u.u6 * 3 + u.u7 * 4 + u.u8 * 5) +
//             (u.u11 * 1 + u.u12 * 1 + u.u15 * 2 + u.u16 * 3 + u.u17 * 4 + u.u18 * 5) +
//             (u.u21 * 1 + u.u22 * 1 + u.u24 * 2 + u.u26 * 3 + u.u27 * 4 + u.u28 * 5)
//         ) AS off_crop
//         FROM " . TB_PREFIX . "vdata v
//         JOIN " . TB_PREFIX . "units u ON v.wref = u.vref
//         WHERE v.owner > 3
//         GROUP BY v.owner
//         ORDER BY off_crop DESC
//         LIMIT 100
//     ) AS top100
// ";
// $result = $database->query($query);
// $avg_off_crop = $result[0]['avg_off_crop'] ?? 0;
// Then multiply by (level / 100) or similar.
