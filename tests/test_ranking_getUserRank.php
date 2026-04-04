<?php

require_once __DIR__ . '/../GameEngine/Ranking.php';

if (!defined('TB_PREFIX')) define('TB_PREFIX', 'test_');
if (!defined('INCLUDE_ADMIN')) define('INCLUDE_ADMIN', true);

class MockDatabase {
    public $dblink;
    public function __construct($link) {
        $this->dblink = $link;
    }
}

$host = getenv('TEST_DB_HOST');
$user = getenv('TEST_DB_USER');
$pass = getenv('TEST_DB_PASS');
$dbname = getenv('TEST_DB_NAME');

if (!$host || !$user) {
    echo "1..0 # SKIP Database credentials not provided via environment variables (TEST_DB_HOST, TEST_DB_USER, TEST_DB_PASS, TEST_DB_NAME).\n";
    exit(0);
}

$dblink = @mysqli_connect($host, $user, $pass, $dbname);

if (!$dblink) {
    echo "1..0 # SKIP Could not connect to the database.\n";
    exit(0);
}

global $database;
$database = new MockDatabase($dblink);

mysqli_query($dblink, "CREATE TEMPORARY TABLE " . TB_PREFIX . "users (id INT AUTO_INCREMENT PRIMARY KEY, access INT)");

mysqli_query($dblink, "INSERT INTO " . TB_PREFIX . "users (access) VALUES (2), (2), (2), (2), (2)");
mysqli_query($dblink, "INSERT INTO " . TB_PREFIX . "users (access) VALUES (11)");

$ranking = new Ranking();

$ranking->rankarray = [
    "pad",
    ['userid' => 10],
    ['userid' => 15],
    ['userid' => 20],
    ['userid' => 25],
    ['userid' => 30],
    ['userid' => 35],
];

$tests = [];
$tests[] = ['id' => 15, 'expected' => 2, 'desc' => 'Normal user search'];
$tests[] = ['id' => 30, 'expected' => 5, 'desc' => 'Last user within range'];
$tests[] = ['id' => 35, 'expected' => 0, 'desc' => 'User outside range but in array'];
$tests[] = ['id' => 999, 'expected' => 0, 'desc' => 'User not in array'];

$passed = 0;
$failed = 0;

echo "1.." . (count($tests) + 1) . "\n";

foreach ($tests as $t) {
    $result = $ranking->getUserRank($t['id']);
    if ($result === $t['expected']) {
        echo "ok - " . $t['desc'] . "\n";
        $passed++;
    } else {
        echo "not ok - " . $t['desc'] . " - Expected: " . $t['expected'] . ", Got: " . $result . "\n";
        $failed++;
    }
}

$ranking->rankarray = [];
$result = $ranking->getUserRank(15);
if ($result === 0) {
    echo "ok - Empty rankarray\n";
    $passed++;
} else {
    echo "not ok - Empty rankarray - Expected: 0, Got: " . $result . "\n";
    $failed++;
}

mysqli_query($dblink, "DROP TEMPORARY TABLE IF EXISTS " . TB_PREFIX . "users");
mysqli_close($dblink);

if ($failed > 0) {
    exit(1);
} else {
    exit(0);
}
