<?php
// Another approach to calculating "biggest offs" is to calculate the total crop consumption of offensive troops for the top 100 players.
// However, querying all troops of all villages of all players is very expensive.
// Using `apall` is very fast and scales perfectly with the server's age and activity.
// Let's implement a dynamic algorithm that calculates troops based on:
// 1. Level of the WW.
// 2. INCREASE_SPEED (to scale for faster servers).
// 3. Or using apall of the top 100 players.

// But wait, the original array given in the comment was "from my first ww (first .org world)".
// It means the standard algorithm used on private servers is often just replacing the hardcoded array with a power function!
// For example:
// Base troops * (WW_Level^1.5 / 100^1.5) ?
