<?php
// Mock setup
$heroesToMock = 1000;

class DB {
    public $queries = 0;
    public function query($sql) {
        $this->queries++;
        return true;
    }
}
$db = new DB();

// Original simulation
$time_start = microtime(true);
for ($i = 1; $i <= $heroesToMock; $i++) {
    $db->query("select heroid, health from hero where `dead`='0' and `heroid`=" . $i);
    // simulate fetch
    $health = 100;
    $damage_health = 10;

    if ($health <= $damage_health) {
        $db->query("update hero set dead=1 where heroid=" . $i);
    } else {
        $db->query("update hero set health=health-10 where heroid=" . $i);
    }
}
$time_end = microtime(true);
$original_time = $time_end - $time_start;
$original_queries = $db->queries;

// Optimized simulation
$db->queries = 0;
$time_start = microtime(true);

$heroIds = range(1, $heroesToMock);
$idsStr = implode(',', $heroIds);
$db->query("select heroid, health from hero where `dead`='0' and `heroid` IN ($idsStr)");
// simulate fetch
$heroesHealth = array_fill_keys($heroIds, 100);

foreach ($heroIds as $i) {
    $health = $heroesHealth[$i];
    $damage_health = 10;
    if ($health <= $damage_health) {
        $db->query("update hero set dead=1 where heroid=" . $i);
    } else {
        $db->query("update hero set health=health-10 where heroid=" . $i);
    }
}

$time_end = microtime(true);
$optimized_time = $time_end - $time_start;
$optimized_queries = $db->queries;

echo "Baseline queries: $original_queries\n";
echo "Baseline time: " . number_format($original_time, 4) . "s\n";
echo "Optimized queries: $optimized_queries\n";
echo "Optimized time: " . number_format($optimized_time, 4) . "s\n";
echo "Improvement: " . number_format((($original_time - $optimized_time) / $original_time) * 100, 2) . "%\n";
