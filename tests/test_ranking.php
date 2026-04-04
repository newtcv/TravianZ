<?php

require_once __DIR__ . '/../GameEngine/Ranking.php';

class TestRanking extends Ranking {
    public $calls = [];

    public function searchRank($name, $field) {
        $this->calls[] = ['searchRank', $name, $field];
        if ($name === 'uid_exists') return 42;
        if ($name === 'uid_not_exists') return 0;
        if ($name === 'wref_exists') return 55;
        if ($name === 'aid_exists') return 100;
        return 123; // default mock value
    }

    public function procRankArray() { $this->calls[] = 'procRankArray'; }
    public function procHeroRankArray() { $this->calls[] = 'procHeroRankArray'; }
    public function procRankRaceArray($race) { $this->calls[] = ['procRankRaceArray', $race]; }
    public function procAttRankArray() { $this->calls[] = 'procAttRankArray'; }
    public function procDefRankArray() { $this->calls[] = 'procDefRankArray'; }
    public function procVRankArray() { $this->calls[] = 'procVRankArray'; }
    public function procARankArray() { $this->calls[] = 'procARankArray'; }
    public function procAAttRankArray() { $this->calls[] = 'procAAttRankArray'; }
    public function procADefRankArray() { $this->calls[] = 'procADefRankArray'; }

    // We can't override getStart as it's private, but we can populate rankarray
    // so it doesn't fail on count().
    public function __construct() {
        $this->rankarray = array_fill(0, 200, "pad");
    }
}

$village = new stdClass();
$session = new stdClass();

function run_test($name, $closure) {
    global $village, $session;
    // reset globals
    $village->wid = 'wref_exists';
    $session->uid = 'uid_exists';
    $_SESSION = [];

    $ranking = new TestRanking();

    try {
        $closure($ranking);
        echo "PASS: $name\n";
    } catch (Exception $e) {
        echo "FAIL: $name - " . $e->getMessage() . "\n";
    }
}

function assertEqual($expected, $actual, $message = '') {
    if ($expected !== $actual) {
        throw new Exception($message . " (Expected: " . print_r($expected, true) . ", Actual: " . print_r($actual, true) . ")");
    }
}

// Tests
run_test("No id provided", function($ranking) {
    $ranking->procRankReq([]);
    assertEqual(['procRankArray', ['searchRank', 'uid_exists', 'userid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']); // searchRank returns 42 for uid_exists
});

run_test("id = 1", function($ranking) {
    $ranking->procRankReq(['id' => 1]);
    assertEqual(['procRankArray'], $ranking->calls);
});

run_test("id = 8, hero = 0", function($ranking) {
    $ranking->procRankReq(['id' => 8, 'hero' => 0]);
    assertEqual(['procHeroRankArray'], $ranking->calls);
    assertEqual('1', $_SESSION['search']);
});

run_test("id = 8, hero != 0", function($ranking) {
    $ranking->procRankReq(['id' => 8, 'hero' => 1]);
    assertEqual(['procHeroRankArray', ['searchRank', 'uid_exists', 'uid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']);
});

run_test("id = 11, searchRank != 0", function($ranking) {
    $ranking->procRankReq(['id' => 11]);
    assertEqual([['procRankRaceArray', 1], ['searchRank', 'uid_exists', 'userid'], ['searchRank', 'uid_exists', 'userid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']);
});

run_test("id = 11, searchRank == 0", function($ranking) {
    global $session;
    $session->uid = 'uid_not_exists';
    $ranking->procRankReq(['id' => 11]);
    assertEqual([['procRankRaceArray', 1], ['searchRank', 'uid_not_exists', 'userid']], $ranking->calls);
    assertEqual('1', $_SESSION['search']);
});

run_test("id = 12", function($ranking) {
    $ranking->procRankReq(['id' => 12]);
    assertEqual([['procRankRaceArray', 2], ['searchRank', 'uid_exists', 'userid'], ['searchRank', 'uid_exists', 'userid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']);
});

run_test("id = 13", function($ranking) {
    $ranking->procRankReq(['id' => 13]);
    assertEqual([['procRankRaceArray', 3], ['searchRank', 'uid_exists', 'userid'], ['searchRank', 'uid_exists', 'userid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']);
});

run_test("id = 31", function($ranking) {
    $ranking->procRankReq(['id' => 31]);
    assertEqual(['procAttRankArray', ['searchRank', 'uid_exists', 'userid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']);
});

run_test("id = 32", function($ranking) {
    $ranking->procRankReq(['id' => 32]);
    assertEqual(['procDefRankArray', ['searchRank', 'uid_exists', 'userid']], $ranking->calls);
    assertEqual('42', $_SESSION['search']);
});

run_test("id = 2", function($ranking) {
    $ranking->procRankReq(['id' => 2]);
    assertEqual(['procVRankArray', ['searchRank', 'wref_exists', 'wref']], $ranking->calls);
    assertEqual('55', $_SESSION['search']);
});

run_test("id = 4, aid = 0", function($ranking) {
    $ranking->procRankReq(['id' => 4, 'aid' => 0]);
    assertEqual(['procARankArray'], $ranking->calls);
    assertEqual('1', $_SESSION['search']);
});

run_test("id = 4, aid != 0", function($ranking) {
    $ranking->procRankReq(['id' => 4, 'aid' => 'aid_exists']);
    assertEqual(['procARankArray', ['searchRank', 'aid_exists', 'id']], $ranking->calls);
    assertEqual('100', $_SESSION['search']);
});

run_test("id = 41, aid = 0", function($ranking) {
    $ranking->procRankReq(['id' => 41, 'aid' => 0]);
    assertEqual(['procAAttRankArray'], $ranking->calls);
    assertEqual('1', $_SESSION['search']);
});

run_test("id = 41, aid != 0", function($ranking) {
    $ranking->procRankReq(['id' => 41, 'aid' => 'aid_exists']);
    assertEqual(['procAAttRankArray', ['searchRank', 'aid_exists', 'id']], $ranking->calls);
    assertEqual('100', $_SESSION['search']);
});

run_test("id = 42, aid = 0", function($ranking) {
    $ranking->procRankReq(['id' => 42, 'aid' => 0]);
    assertEqual(['procADefRankArray'], $ranking->calls);
    assertEqual('1', $_SESSION['search']);
});

run_test("id = 42, aid != 0", function($ranking) {
    $ranking->procRankReq(['id' => 42, 'aid' => 'aid_exists']);
    assertEqual(['procADefRankArray', ['searchRank', 'aid_exists', 'id']], $ranking->calls);
    assertEqual('100', $_SESSION['search']);
});

// Test a case where searchRank returns the default large number
run_test("searchRank returns large number", function($ranking) {
    global $session;
    $session->uid = 'some_other_uid'; // will return 123
    $ranking->procRankReq(['id' => 31]);
    // the mock will return 123 for default, array size is 200, so it fits.
    assertEqual('123', $_SESSION['search']);
});

// Re-run test where search > rankarray length with an empty rankarray
run_test("searchRank returns large number > array size", function($ranking) {
    $ranking->rankarray = ["pad", "data"]; // size 2
    $ranking->procRankReq(['id' => 31]);
    // The search returns 42 (uid_exists). Array size is 2.
    // getStart bounds it to count - 1 = 1.
    assertEqual('1', $_SESSION['search']);
});
