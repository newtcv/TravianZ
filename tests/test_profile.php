<?php
require_once __DIR__ . '/../GameEngine/Profile.php';

class ProfileTestMock extends Profile {
    public $calls = [];

    protected function removeMeSit($get) {
        $this->calls[] = ['method' => 'removeMeSit', 'args' => [$get]];
    }

    protected function removeSitter($get) {
        $this->calls[] = ['method' => 'removeSitter', 'args' => [$get]];
    }

    protected function cancelDeleting($get) {
        $this->calls[] = ['method' => 'cancelDeleting', 'args' => [$get]];
    }
}

// Simple test framework
$failures = 0;
function assertEqual($expected, $actual, $message) {
    global $failures;
    if ($expected !== $actual) {
        echo "FAIL: $message\n";
        echo "Expected: " . print_r($expected, true) . "\n";
        echo "Actual: " . print_r($actual, true) . "\n";
        $failures++;
    } else {
        echo "PASS: $message\n";
    }
}

echo "Testing Profile::procSpecial()\n";
echo "------------------------------\n";

// Test 1: Missing 'e' key
$profile = new ProfileTestMock();
$profile->procSpecial([]);
assertEqual([], $profile->calls, "Missing 'e' key should call no internal methods");

// Test 2: 'e' = 2 -> removeMeSit
$profile = new ProfileTestMock();
$get2 = ['e' => 2, 'id' => 123];
$profile->procSpecial($get2);
assertEqual([['method' => 'removeMeSit', 'args' => [$get2]]], $profile->calls, "'e'=2 should call removeMeSit");

// Test 3: 'e' = 3 -> removeSitter
$profile = new ProfileTestMock();
$get3 = ['e' => 3, 'id' => 123];
$profile->procSpecial($get3);
assertEqual([['method' => 'removeSitter', 'args' => [$get3]]], $profile->calls, "'e'=3 should call removeSitter");

// Test 4: 'e' = 4 -> cancelDeleting
$profile = new ProfileTestMock();
$get4 = ['e' => 4, 'id' => 123];
$profile->procSpecial($get4);
assertEqual([['method' => 'cancelDeleting', 'args' => [$get4]]], $profile->calls, "'e'=4 should call cancelDeleting");

// Test 5: Unhandled 'e' value
$profile = new ProfileTestMock();
$profile->procSpecial(['e' => 999]);
assertEqual([], $profile->calls, "Unhandled 'e' value should call no internal methods");

if ($failures > 0) {
    echo "\n$failures test(s) failed.\n";
    exit(1);
} else {
    echo "\nAll tests passed successfully.\n";
    exit(0);
}
