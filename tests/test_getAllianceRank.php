<?php
// Mocking some globals and constants that Ranking.php might need
define('TB_PREFIX', 's1_');
define('INCLUDE_ADMIN', false);

// Mock database to avoid errors on inclusion if any
$database = new stdClass();
$database->dblink = null;
$GLOBALS['db'] = new stdClass();

require_once 'GameEngine/Ranking.php';

class TestRanking extends Ranking {
    public function procARankArray() {
        // Do nothing, we will manually set rankarray
    }

    public function setRankArray($array) {
        $this->rankarray = $array;
    }
}

function assertEquals($expected, $actual, $message) {
    if ($expected === $actual) {
        echo "PASS: $message\n";
    } else {
        echo "FAIL: $message. Expected " . var_export($expected, true) . ", got " . var_export($actual, true) . "\n";
        return false;
    }
    return true;
}

$ranking = new TestRanking();

// Test Case 1: Alliance ID exists
$ranking->setRankArray([
    'pad',
    1 => ['id' => 10, 'tag' => 'TAG1'],
    2 => ['id' => 20, 'tag' => 'TAG2'],
]);
assertEquals(1, $ranking->getAllianceRank(10), "Should find alliance with ID 10 at rank 1");
assertEquals(2, $ranking->getAllianceRank(20), "Should find alliance with ID 20 at rank 2");

// Test Case 2: Alliance ID does not exist
assertEquals(false, $ranking->getAllianceRank(30), "Should return false for non-existent alliance ID 30");

// Test Case 3: Small or empty rank array
$ranking->setRankArray(['pad']);
assertEquals(1, $ranking->getAllianceRank(10), "Should return 1 when rankarray only has 'pad'");

$ranking->setRankArray([]);
assertEquals(1, $ranking->getAllianceRank(10), "Should return 1 when rankarray is empty");

// Test Case 4: Internal pointer issue (Expected to fail if not fixed)
$ranking->setRankArray([
    'pad',
    1 => ['id' => 10, 'tag' => 'TAG1'],
    2 => ['id' => 20, 'tag' => 'TAG2'],
]);
// Move pointer to the end
end($ranking->rankarray);
assertEquals(1, $ranking->getAllianceRank(10), "Should find alliance with ID 10 even if pointer was at the end");
