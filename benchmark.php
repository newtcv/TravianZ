<?php

$db = new PDO('sqlite::memory:');

$db->exec("CREATE TABLE hero (uid INTEGER)");
$db->exec("CREATE TABLE mdata (owner INTEGER, target INTEGER)");
$db->exec("CREATE TABLE ndata (uid INTEGER)");
$db->exec("CREATE TABLE users (id INTEGER)");
$db->exec("CREATE TABLE deleting (uid INTEGER)");

// Insert some data
for ($i = 0; $i < 1000; $i++) {
    $db->exec("INSERT INTO hero (uid) VALUES ($i)");
    $db->exec("INSERT INTO mdata (owner, target) VALUES ($i, $i)");
    $db->exec("INSERT INTO ndata (uid) VALUES ($i)");
    $db->exec("INSERT INTO users (id) VALUES ($i)");
    $db->exec("INSERT INTO deleting (uid) VALUES ($i)");
}

$uids = range(0, 999);

$start = microtime(true);
foreach ($uids as $uid) {
    $db->exec("DELETE FROM hero WHERE uid = $uid");
    $db->exec("DELETE FROM mdata WHERE target = $uid OR owner = $uid");
    $db->exec("DELETE FROM ndata WHERE uid = $uid");
    $db->exec("DELETE FROM users WHERE id = $uid");
    $db->exec("DELETE FROM deleting WHERE uid = $uid");
}
$end = microtime(true);

echo "Baseline (N+1): " . ($end - $start) . " seconds\n";


// Reset data
$db->exec("DELETE FROM hero");
$db->exec("DELETE FROM mdata");
$db->exec("DELETE FROM ndata");
$db->exec("DELETE FROM users");
$db->exec("DELETE FROM deleting");
for ($i = 0; $i < 1000; $i++) {
    $db->exec("INSERT INTO hero (uid) VALUES ($i)");
    $db->exec("INSERT INTO mdata (owner, target) VALUES ($i, $i)");
    $db->exec("INSERT INTO ndata (uid) VALUES ($i)");
    $db->exec("INSERT INTO users (id) VALUES ($i)");
    $db->exec("INSERT INTO deleting (uid) VALUES ($i)");
}

$start = microtime(true);

$uid_str = implode(',', $uids);
$db->exec("DELETE FROM hero WHERE uid IN ($uid_str)");
$db->exec("DELETE FROM mdata WHERE target IN ($uid_str) OR owner IN ($uid_str)");
$db->exec("DELETE FROM ndata WHERE uid IN ($uid_str)");
$db->exec("DELETE FROM users WHERE id IN ($uid_str)");
$db->exec("DELETE FROM deleting WHERE uid IN ($uid_str)");

$end = microtime(true);
echo "Optimized (IN): " . ($end - $start) . " seconds\n";
