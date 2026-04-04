<?php
// Let's implement the dynamic generation of Natar troops based on "100 biggest offs".
// It is computationally expensive to scan all units.
// But we could scan `apall` (attack points) to approximate the server's top 100 offensive players.
// OR, we can just replace it with the mathematical algorithm from `travian-new-script` but modified for TravianZ arrays.
// Actually, looking at the user's requirement: "Use correct Natar attack algorithm".
// There is an official Travian Answers formula for Natar attacks on artifacts/WW?
// For WW: "The number of attacking troops depends on the level of the WW and the server's top 100 offensive armies."
// Since this is exactly what the comment says, I should compute the top 100 offensive armies!
// Wait! If I run a query on `units` table grouped by owner:
/*
SELECT owner, SUM(u1*... + u2*... + ...) AS crop_consumption
FROM %PREFIX%vdata v
JOIN %PREFIX%units u ON v.wref = u.vref
GROUP BY v.owner
ORDER BY crop_consumption DESC
LIMIT 100
*/
// It's not *that* slow because units table has 1 row per village!
// It might take 10ms-100ms. And it's only executed every 5 levels of WW, which is extremely rare.
