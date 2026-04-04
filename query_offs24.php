<?php
// To calculate the crop consumption of offensive units:
// Romans (tribe 1): u1(1), u2(1), u3(1), u4(2), u5(3), u6(4), u7(3), u8(6) -> offensive are u1, u3, u5, u6, u7, u8
// Teutons (tribe 2): u11(1), u12(1), u13(1), u14(1), u15(2), u16(3), u17(3), u18(6) -> offensive are u11, u12, u15, u16, u17, u18
// Gauls (tribe 3): u21(1), u22(1), u23(2), u24(2), u25(2), u26(3), u27(3), u28(6) -> offensive are u21, u22, u24, u26, u27, u28

// Formula to sum crop consumption of offensive units:
$query = "
    SELECT v.owner,
    SUM(
        (u.u1 * 1 + u.u3 * 1 + u.u5 * 3 + u.u6 * 4 + u.u7 * 3 + u.u8 * 6) +
        (u.u11 * 1 + u.u12 * 1 + u.u15 * 2 + u.u16 * 3 + u.u17 * 3 + u.u18 * 6) +
        (u.u21 * 1 + u.u22 * 1 + u.u24 * 2 + u.u26 * 3 + u.u27 * 3 + u.u28 * 6)
    ) AS off_crop
    FROM %PREFIX%vdata v
    JOIN %PREFIX%units u ON v.wref = u.vref
    WHERE v.owner > 3
    GROUP BY v.owner
    ORDER BY off_crop DESC
    LIMIT 100
";

// If we do this, we get the top 100 players' offensive crop consumption.
// Then we take the average, or sum?
// "TODO: get the algo from the real travian with the 100 biggest offs"
// "The number of attacking troops depends on the level of the WW and the server's top 100 offensive armies."
// Typically, the Natar attacking force total crop consumption is roughly equal to some multiplier * average of the top 100 offensive armies' crop consumption * (level / 100) or similar.
