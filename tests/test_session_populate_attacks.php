<?php

define('TEST_RUNNER', true);

require_once __DIR__ . '/../GameEngine/Session.php';

class MockDatabase {
    public $movementData = [];
    public function getMovement($type, $wid, $status) {
        return $this->movementData;
    }
}

class MockVillage {
    public $wid = 100;
}

// Mock dependencies
global $database, $village;
$database = new MockDatabase();
$village = new MockVillage();

// Use reflection to instantiate Session without running its constructor (since the constructor relies on even more global dependencies)
$rc = new ReflectionClass('Session');
$session = $rc->newInstanceWithoutConstructor();

// Test runner helper
$testsPassed = 0;
$testsTotal = 0;

function assertTest($condition, $name) {
    global $testsPassed, $testsTotal;
    $testsTotal++;
    if ($condition) {
        echo "Passed: $name\n";
        $testsPassed++;
    } else {
        echo "Failed: $name\n";
    }
}

// The tests

// Test 1: Empty movements
$_SESSION = [];
$database->movementData = [];
$session->populateAttacks();
assertTest(empty($_SESSION['troops_movement']), "Empty movements should not populate session");

// Test 2: Scout movement (type 1)
$_SESSION = [];
$database->movementData = [
    ['attack_type' => 1, 'to' => 200]
];
$session->populateAttacks();
assertTest(isset($_SESSION['troops_movement']['scouts']) && $_SESSION['troops_movement']['scouts'] === [200], "Scout movements (type 1)");

// Test 3: Enforcement movement (type 2)
$_SESSION = [];
$database->movementData = [
    ['attack_type' => 2, 'to' => 300]
];
$session->populateAttacks();
assertTest(isset($_SESSION['troops_movement']['enforcements']) && $_SESSION['troops_movement']['enforcements'] === [300], "Enforcement movements (type 2)");

// Test 4: Attack movement (type 3)
$_SESSION = [];
$database->movementData = [
    ['attack_type' => 3, 'to' => 400]
];
$session->populateAttacks();
assertTest(isset($_SESSION['troops_movement']['attacks']) && $_SESSION['troops_movement']['attacks'] === [400], "Attack movements (type 3)");

// Test 5: Attack movement (type 4)
$_SESSION = [];
$database->movementData = [
    ['attack_type' => 4, 'to' => 500]
];
$session->populateAttacks();
assertTest(isset($_SESSION['troops_movement']['attacks']) && $_SESSION['troops_movement']['attacks'] === [500], "Attack movements (type 4)");

// Test 6: Mixed movements
$_SESSION = [];
$database->movementData = [
    ['attack_type' => 1, 'to' => 101],
    ['attack_type' => 2, 'to' => 102],
    ['attack_type' => 3, 'to' => 103],
    ['attack_type' => 4, 'to' => 104],
    ['attack_type' => 99, 'to' => 105], // Unknown type
];
$session->populateAttacks();
assertTest(
    isset($_SESSION['troops_movement']['scouts']) && $_SESSION['troops_movement']['scouts'] === [101] &&
    isset($_SESSION['troops_movement']['enforcements']) && $_SESSION['troops_movement']['enforcements'] === [102] &&
    isset($_SESSION['troops_movement']['attacks']) && $_SESSION['troops_movement']['attacks'] === [103, 104] &&
    !isset($_SESSION['troops_movement']['unknown']),
    "Mixed movements and unknown types ignored"
);

echo "\nTests Complete: $testsPassed / $testsTotal passed.\n";
if ($testsPassed !== $testsTotal) {
    exit(1);
}
