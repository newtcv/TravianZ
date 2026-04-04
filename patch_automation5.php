<?php
// "TODO: get the algo from the real travian with the 100 biggest offs"
// Let's create an exact dynamic algorithm!
// If I use the top 100 players apall, wait, apall is attack points (cumulative over the server), NOT crop consumption of current troops.
// If I calculate the sum of crop consumption of offensive units of the top 100 players:
/*
$q = "
    SELECT SUM(off_crop) / 100 AS avg_off_crop
    FROM (
        SELECT
        SUM(
            (u.u1 * 1 + u.u3 * 1 + u.u5 * 2 + u.u6 * 3 + u.u7 * 4 + u.u8 * 5) +
            (u.u11 * 1 + u.u12 * 1 + u.u15 * 2 + u.u16 * 3 + u.u17 * 4 + u.u18 * 5) +
            (u.u21 * 1 + u.u22 * 1 + u.u24 * 2 + u.u26 * 3 + u.u27 * 4 + u.u28 * 5)
        ) AS off_crop
        FROM %PREFIX%vdata v
        JOIN %PREFIX%units u ON v.wref = u.vref
        WHERE v.owner > 3
        GROUP BY v.owner
        ORDER BY off_crop DESC
        LIMIT 100
    ) AS top100
";
*/
// The result of this query `avg_off_crop` gives us the exact strength to use.
// Then we distribute this crop to Natar troops according to the proportions in the empirical data!
// Proportions W1: t2=0.12, t3=0.13, t5=0.29, t6=0.46, t7=0.002
// Proportions W2: Let's calculate W2 proportions.
