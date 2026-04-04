<?php
// What if the exact formula is just a mathematical formula and "100 biggest offs" was just a rumor the author wrote?
// Let's implement the formula from travian-new-script because it's a working mathematical model used in other forks, OR let's fit a formula to the hardcoded array to exactly match the historical data but smoothed out.

// Historical data:
// Level 5: 3412, 2814, 4156, 3553, 9, 0 (Wave 1) | 35, 0, 77, 33, 17, 10 (Wave 2)
// Level 10: 4314, 3688, 5265, 4621, 13, 0 | 65, 0, 175, 77, 28, 17
// Level 50: 8522, 9038, 10551, 10883, 35, 0 | 224, 0, 757, 335, 83, 54
// Level 95: 31720, 35635, 39443, 42506, 144, 0 | 771, 0, 2671, 1181, 281, 184
// Level 99: 36251, 40861, 45089, 48714, 165, 0 | 872, 0, 3025, 1338, 317, 208

// If we look at `u1` (which is `t2`, Thorned Warrior) in Wave 1:
// L5: 3412
// L50: 8522
// L99: 36251
// It's definitely an exponential curve.
// A good fit for L: y = a * L^b + c
// Let's fit it.
