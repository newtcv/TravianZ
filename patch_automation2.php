<?php
// In TravianZ, the addAttack expects:
// t1, t2, t3, t4, t5, t6, t7, t8
// The current startNatarAttack call:
// addAttack($row['wref'], 0, $units[0][0], $units[0][1], 0, $units[0][2], $units[0][3], $units[0][4], $units[0][5], ...)
// So it sends:
// t1 = 0
// t2 = $units[0][0]
// t3 = $units[0][1]
// t4 = 0
// t5 = $units[0][2]
// t6 = $units[0][3]
// t7 = $units[0][4]
// t8 = $units[0][5]

// This perfectly aligns with the travian-new-script missing `t4`.
// But travian-new-script ALSO includes `t1`.
// The historical data for level 50:
// 8522 (t2), 9038 (t3), 10551 (t5), 10883 (t6), 35 (t7), 0 (t8)
// The calculation above gives:
// t1 = 62500, t2 = 31250, t3 = 20833, t5 = 12500, t6 = 10417, t7 = 8929, t8 = 7813
// This sends WAY more rams and catapults (8929 and 7813 instead of 35 and 0).
// In Travian, Natar WW attacks definitely send catapults!
// Wait, the historical data in wave 1: 35 rams, 0 catapults.
// Wave 2: 224 (t2), 0 (t3), 757 (t5), 335 (t6), 83 (t7), 54 (t8)
// So wave 1 is the clearing wave (Rams, no Catapults).
// Wave 2 is the destroying wave (Catapults).
