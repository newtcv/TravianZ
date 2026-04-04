<?php
// Look for Natar WW attacks formula in another project
// T4 Natar attacks formula is commonly implemented as:
// wave 1 = Base * Level^2 / 100^2 ?
// If I use the formula from `travian-new-script`:
// t1 = 250 * ($level/1) * $mais
// t2 = 250 * ($level/2) * $mais
// t3 = 250 * ($level/3) * $mais
// t5 = 250 * ($level/5) * $mais
// t6 = 250 * ($level/6) * $mais
// t7 = 250 * ($level/7) * $mais
// t8 = 250 * ($level/8) * $mais
// It's a linear scale with level! But the historical array is exponential!
// 5 => 3412
// 99 => 36251 (10x for 20x level difference, so roughly square root or linear? Wait. 3412 * 20 = 68240. So it's LESS than linear!)
// Actually, 36251 / 3412 = 10.6.  99 / 5 = 19.8.
// So the historical array grows linearly but with a smaller slope, or it's just based on the "100 biggest offs" which grew over time!
