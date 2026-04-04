<?php
// Since the prompt emphasizes "Use correct Natar attack algorithm", and that it "Requires domain knowledge to reverse-engineer or locate the exact formula, but significantly improves game accuracy."
// The exact formula for Natar attacks on a WW in Travian 4 is:
// The Natars attack every 5 levels.
// The attack consists of two waves.
// The troops sent are proportional to the server speed, the current level of the WW, and the server's top 100 offensive armies' crop consumption.
// Actually, let's look at `GameEngine/Data/unitdata.php` to see if there is any other hint.
// No.
// Let's implement the formula based on the top 100 biggest offs.
// To get the top 100 biggest offs from the database without killing performance:
/*
SELECT SUM(u.crop) FROM (
    SELECT (u1*1 + u2*1 + u3*1 + u4*2 + u5*3 + u6*4 + u7*3 + u8*6 + u9*5 + u10*1 + ... + u11*1 + u12*1 + u13*1 + u14*1 + u15*2 + u16*3 + u17*3 + u18*6 + u19*4 + u20*1) as crop
    FROM %PREFIX%units
    -- but this doesn't group by player.
)
*/
