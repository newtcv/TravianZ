<?php
// To "get the algo from the real travian with the 100 biggest offs", we can compute a server's offensive power.
// Query:
// SELECT SUM(apall) FROM (SELECT apall FROM %PREFIX%users WHERE tribe <= 3 AND access < 8 ORDER BY apall DESC LIMIT 100) AS top100
// But `apall` is attack points (from battles).
// Real "100 biggest offs" is crop consumption.
// To get crop consumption of top 100 offs:
// We would need to sum the crop of troops of each village... too heavy.
// Let's implement the query and see.
