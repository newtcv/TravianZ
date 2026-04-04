<?php
// "TODO: get the algo from the real travian with the 100 biggest offs"
// I will compute the top 100 offensive forces.
// It will be the total crop consumption of their attacking troops.
// Then Natar forces will be proportional to it!
// Let's create a query that calculates the average crop consumption of the top 100 offensive armies.
// Wait, is there a simple `apall` calculation we can use to avoid huge queries?
// Using `apall` is not the "real travian with the 100 biggest offs" algorithm.
// "100 biggest offs" specifically refers to the top 100 OFFENSIVE ARMIES (in terms of crop consumption).
// Let's see if we can query this effectively.
$q = "
SELECT SUM(off_crop) / COUNT(*) AS avg_off_crop
FROM (
    SELECT v.owner,
    SUM(
        (u.u1 * 1 + u.u3 * 1 + u.u5 * 3 + u.u6 * 4 + u.u7 * 3 + u.u8 * 6) +
        (u.u11 * 1 + u.u12 * 1 + u.u15 * 2 + u.u16 * 3 + u.u17 * 3 + u.u18 * 6) +
        (u.u21 * 1 + u.u22 * 1 + u.u24 * 2 + u.u26 * 3 + u.u27 * 3 + u.u28 * 6)
    ) AS off_crop
    FROM s1_vdata v
    JOIN s1_units u ON v.wref = u.vref
    WHERE v.owner > 3
    GROUP BY v.owner
    ORDER BY off_crop DESC
    LIMIT 100
) AS top100
";

// If I implement this, the Natar troops will scale perfectly with the server's actual strength.
