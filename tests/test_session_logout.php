<?php

/**
 * Unit test for Session::Logout() in GameEngine/Session.php
 */

define('TESTING', true);

// Include the autoloader and the target class file
// This is much safer than `eval()` and ensures the correct PHP context.
require_once __DIR__ . '/../GameEngine/Session.php';

$passed = 0;
$failed = 0;

function assertEqual($expected, $actual, $message) {
    global $passed, $failed;
    if ($expected === $actual) {
        $passed++;
        echo "[PASS] $message\n";
    } else {
        $failed++;
        echo "[FAIL] $message\n";
        echo "       Expected: " . var_export($expected, true) . "\n";
        echo "       Actual:   " . var_export($actual, true) . "\n";
    }
}

function assertFalse($actual, $message) {
    assertEqual(false, $actual, $message);
}

// Mock Database
class MockDatabase {
    public $updateUserField_calls = [];
    public function updateUserField($username, $field, $value, $unknown) {
        $this->updateUserField_calls[] = [$username, $field, $value, $unknown];
    }
}

global $database;
$database = new MockDatabase();

// Setup session environment
ini_set("session.use_cookies", "1");
@session_start();

$_SESSION['username'] = 'test_user';
$_SESSION['test_destroy'] = 'should_be_cleared';

// Instantiate Session without invoking its constructor (which accesses $_SERVER, $_SESSION heavily)
$reflection = new ReflectionClass('Session');
$session = $reflection->newInstanceWithoutConstructor();

$session->logged_in = true;

// Act
$session->Logout();

// Assert
assertFalse($session->logged_in, "Session::Logout() should set logged_in to false");

assertEqual(1, count($database->updateUserField_calls), "updateUserField should be called exactly once");
assertEqual('test_user', $database->updateUserField_calls[0][0], "updateUserField should be called with correct username");
assertEqual('sessid', $database->updateUserField_calls[0][1], "updateUserField should be called with field 'sessid'");
assertEqual('', $database->updateUserField_calls[0][2], "updateUserField should be called with an empty string as value");
assertEqual(0, $database->updateUserField_calls[0][3], "updateUserField should be called with 0 as the 4th parameter");

assertFalse(isset($_SESSION['test_destroy']), "session_destroy() + session_start() should clear all session data");
assertFalse(isset($_SESSION['username']), "session_destroy() + session_start() should clear the username from session");

echo "\nTests Passed: $passed\n";
echo "Tests Failed: $failed\n";

if ($failed > 0) {
    exit(1);
}
