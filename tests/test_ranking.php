<?php

require_once 'GameEngine/Ranking.php';

echo "Running tests for Ranking::procRank...\n";

function runTest($name, $closure) {
    $_SESSION = [];
    $ranking = new Ranking();
    $ranking->rankarray = [
        "pad",
        ['username' => 'user1', 'tag' => 'tag1', 'name' => 'name1', 'userid' => 1],
        ['username' => 'user2', 'tag' => 'tag2', 'name' => 'name2', 'userid' => 2],
        ['username' => 'user3', 'tag' => 'tag3', 'name' => 'name3', 'userid' => 3],
    ];
    // fill rankarray so count is 30 for testing pagination
    for($i = 4; $i <= 30; $i++) {
        $ranking->rankarray[] = ['username' => "user$i", 'tag' => "tag$i", 'name' => "name$i", 'userid' => $i];
    }

    try {
        $closure($ranking);
        echo "✅ PASS: $name\n";
    } catch (Exception $e) {
        echo "❌ FAIL: $name - " . $e->getMessage() . "\n";
        exit(1);
    }
}

function assertEquals($expected, $actual, $message = '') {
    if ($expected !== $actual) {
        throw new Exception(($message ? "$message: " : "") . "Expected " . print_r($expected, true) . ", got " . print_r($actual, true));
    }
}

runTest("Empty post does nothing", function($ranking) {
    $ranking->procRank([]);
    assertEquals([], $_SESSION);
});

runTest("ft missing does nothing", function($ranking) {
    $ranking->procRank(['rank' => 1]);
    assertEquals([], $_SESSION);
});

runTest("r1 with rank", function($ranking) {
    $ranking->procRank(['ft' => 'r1', 'rank' => '5']);
    assertEquals('5', $_SESSION['search']);
    assertEquals('0', $_SESSION['start']);
});

runTest("r1 with rank > 20 (pagination)", function($ranking) {
    $ranking->procRank(['ft' => 'r1', 'rank' => '25']);
    assertEquals('25', $_SESSION['search']);
    assertEquals('20', $_SESSION['start']); // 20 * 2 - 19 - 1 = 20
});

runTest("r1 with rank > count (capped)", function($ranking) {
    $ranking->procRank(['ft' => 'r1', 'rank' => '100']);
    assertEquals('30', $_SESSION['search']); // count is 31 (pad + 30), count - 1 = 30
    assertEquals('20', $_SESSION['start']);
});

runTest("r1 with name", function($ranking) {
    $ranking->procRank(['ft' => 'r1', 'name' => 'user2']);
    assertEquals('2', $_SESSION['search']);
    assertEquals('0', $_SESSION['start']);
});

runTest("r12 with name (same group)", function($ranking) {
    $ranking->procRank(['ft' => 'r12', 'name' => 'user3']);
    assertEquals('3', $_SESSION['search']);
    assertEquals('0', $_SESSION['start']);
});

runTest("r1 with both rank and name (name overrides)", function($ranking) {
    $ranking->procRank(['ft' => 'r1', 'rank' => '10', 'name' => 'user2']);
    assertEquals('2', $_SESSION['search']);
});

runTest("r4 with name (searches tag)", function($ranking) {
    $ranking->procRank(['ft' => 'r4', 'name' => 'tag3']);
    assertEquals('3', $_SESSION['search']);
});

runTest("r41 with name (searches tag)", function($ranking) {
    $ranking->procRank(['ft' => 'r41', 'name' => 'tag2']);
    assertEquals('2', $_SESSION['search']);
});

runTest("r2 with name (searches name)", function($ranking) {
    $ranking->procRank(['ft' => 'r2', 'name' => 'name3']);
    assertEquals('3', $_SESSION['search']);
});

runTest("r8 with name (searches name)", function($ranking) {
    $ranking->procRank(['ft' => 'r8', 'name' => 'name2']);
    assertEquals('2', $_SESSION['search']);
});

runTest("searchRank with non-existent name", function($ranking) {
    $ranking->procRank(['ft' => 'r1', 'name' => 'nonexistent']);
    // if searchRank doesn't find it, it returns the name
    assertEquals('nonexistent', $_SESSION['search']);
    // start is not set because search is not numeric
    assertEquals(false, isset($_SESSION['start']));
});

echo "All tests passed!\n";
