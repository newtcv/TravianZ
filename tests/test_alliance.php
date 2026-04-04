<?php

// Mock classes
class MockSession {
    public $alliance;
    public $uid;
}

class MockDatabase {
    public $calls = [];
    public $allianceData = [];
    public $permData = [];
    public $inviteData = [];

    public function getAlliance($alliance) {
        $this->calls[] = ['method' => 'getAlliance', 'args' => [$alliance]];
        return $this->allianceData;
    }

    public function getAlliPermissions($uid, $alliance) {
        $this->calls[] = ['method' => 'getAlliPermissions', 'args' => [$uid, $alliance]];
        return $this->permData;
    }

    public function getInvitation($uid) {
        $this->calls[] = ['method' => 'getInvitation', 'args' => [$uid]];
        return $this->inviteData;
    }
}

// Global variables required by procAlliance
$session = new MockSession();
$database = new MockDatabase();

// Make sure the file exists before requiring
require_once __DIR__ . '/../GameEngine/Alliance.php';

// A simple test runner
$failed = 0;

function assertEqual($expected, $actual, $message) {
    global $failed;
    if ($expected !== $actual) {
        echo "FAIL: $message\n";
        echo "Expected: " . print_r($expected, true) . "\n";
        echo "Actual: " . print_r($actual, true) . "\n";
        $failed++;
    } else {
        echo "PASS: $message\n";
    }
}

// Test 1: User in Alliance
echo "\n--- Test 1: User in Alliance ---\n";
$session->alliance = 123;
$session->uid = 456;
$database->calls = [];
$database->allianceData = ['id' => 123, 'name' => 'Test Ally'];
$database->permData = ['opt1' => 1, 'opt2' => 0];

$alliance = new Alliance();
$alliance->procAlliance([]);

assertEqual(123, $alliance->allianceArray['id'], "allianceArray should be populated correctly");
assertEqual('Test Ally', $alliance->allianceArray['name'], "allianceArray should be populated correctly");
assertEqual(1, $alliance->userPermArray['opt1'], "userPermArray should be populated correctly");
assertEqual(0, $alliance->userPermArray['opt2'], "userPermArray should be populated correctly");
assertEqual('getAlliance', $database->calls[0]['method'], "database->getAlliance should be called");
assertEqual([123], $database->calls[0]['args'], "database->getAlliance should be called with correct alliance ID");
assertEqual('getAlliPermissions', $database->calls[1]['method'], "database->getAlliPermissions should be called");
assertEqual([456, 123], $database->calls[1]['args'], "database->getAlliPermissions should be called with correct args");

// Test 2: User Not in Alliance (With Invites)
echo "\n--- Test 2: User Not in Alliance (With Invites) ---\n";
$session->alliance = 0;
$session->uid = 789;
$database->calls = [];
$database->inviteData = [
    ['id' => 1, 'uid' => 789, 'alliance' => 111],
    ['id' => 2, 'uid' => 789, 'alliance' => 222]
];

$alliance = new Alliance();
$alliance->procAlliance([]);

assertEqual(true, $alliance->gotInvite, "gotInvite should be true");
assertEqual(2, count($alliance->inviteArray), "inviteArray should have 2 elements");
assertEqual(111, $alliance->inviteArray[0]['alliance'], "inviteArray data should match");
assertEqual('getInvitation', $database->calls[0]['method'], "database->getInvitation should be called");
assertEqual([789], $database->calls[0]['args'], "database->getInvitation should be called with correct uid");

// Test 3: User Not in Alliance (No Invites)
echo "\n--- Test 3: User Not in Alliance (No Invites) ---\n";
$session->alliance = 0;
$session->uid = 999;
$database->calls = [];
$database->inviteData = [];

$alliance = new Alliance();
$alliance->procAlliance([]);

assertEqual(false, $alliance->gotInvite, "gotInvite should be false");
assertEqual(0, count($alliance->inviteArray), "inviteArray should be empty");
assertEqual('getInvitation', $database->calls[0]['method'], "database->getInvitation should be called");
assertEqual([999], $database->calls[0]['args'], "database->getInvitation should be called with correct uid");

if ($failed > 0) {
    echo "\n$failed tests failed.\n";
    exit(1);
} else {
    echo "\nAll tests passed successfully.\n";
    exit(0);
}
