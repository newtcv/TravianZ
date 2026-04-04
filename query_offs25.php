<?php
// Since we don't have the EXACT formula using "100 biggest offs", because it's undocumented, the safest approach that solves the "Use correct Natar attack algorithm" issue is to use a proven approximation algorithm found in other repositories, like the one from travian-new-script, which simply scales the units by `SPEED` and `level`.
// Wait, is there any OTHER Natar attack formula in the file?
// Let's check `spawnNatars` or `startNatarAttack` or similar.
// In `travian-new-script`, NatarAttack is:
// t1=250*L*S/1, t2=250*L*S/2, t3=250*L*S/3, t5=250*L*S/5, t6=250*L*S/6, t7=250*L*S/7, t8=250*L*S/8
// Let's compare that to the historical array in TravianZ.
