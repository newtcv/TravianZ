<?php

require_once __DIR__ . '/../GameEngine/Profile.php';

class MockProfile extends Profile {
    public $calledMethods = [];

    protected function updateProfile($post) {
        $this->calledMethods[] = 'updateProfile';
    }

    protected function updateAccount($post) {
        $this->calledMethods[] = 'updateAccount';
    }

    protected function setvactionmode($post) {
        $this->calledMethods[] = 'setvactionmode';
    }

    protected function gpack($post) {
        $this->calledMethods[] = 'gpack';
    }
}

function run_profile_tests() {
    $testsPassed = 0;
    $testsFailed = 0;

    // Test 1: ft = p1 calls updateProfile
    $profile = new MockProfile();
    $profile->procProfile(['ft' => 'p1']);
    if ($profile->calledMethods === ['updateProfile']) {
        echo "Test 1 Passed\n";
        $testsPassed++;
    } else {
        echo "Test 1 Failed: Expected ['updateProfile'], got " . json_encode($profile->calledMethods) . "\n";
        $testsFailed++;
    }

    // Test 2: ft = p3 calls updateAccount
    $profile = new MockProfile();
    $profile->procProfile(['ft' => 'p3']);
    if ($profile->calledMethods === ['updateAccount']) {
        echo "Test 2 Passed\n";
        $testsPassed++;
    } else {
        echo "Test 2 Failed: Expected ['updateAccount'], got " . json_encode($profile->calledMethods) . "\n";
        $testsFailed++;
    }

    // Test 3: ft = p4 calls setvactionmode
    $profile = new MockProfile();
    $profile->procProfile(['ft' => 'p4']);
    if ($profile->calledMethods === ['setvactionmode']) {
        echo "Test 3 Passed\n";
        $testsPassed++;
    } else {
        echo "Test 3 Failed: Expected ['setvactionmode'], got " . json_encode($profile->calledMethods) . "\n";
        $testsFailed++;
    }

    // Test 4: s = 4 calls gpack
    $profile = new MockProfile();
    $profile->procProfile(['s' => 4]);
    if ($profile->calledMethods === ['gpack']) {
        echo "Test 4 Passed\n";
        $testsPassed++;
    } else {
        echo "Test 4 Failed: Expected ['gpack'], got " . json_encode($profile->calledMethods) . "\n";
        $testsFailed++;
    }

    // Test 5: ft = p1 and s = 4 calls both updateProfile and gpack
    $profile = new MockProfile();
    $profile->procProfile(['ft' => 'p1', 's' => 4]);
    if ($profile->calledMethods === ['updateProfile', 'gpack']) {
        echo "Test 5 Passed\n";
        $testsPassed++;
    } else {
        echo "Test 5 Failed: Expected ['updateProfile', 'gpack'], got " . json_encode($profile->calledMethods) . "\n";
        $testsFailed++;
    }

    // Test 6: no valid ft or s calls nothing
    $profile = new MockProfile();
    $profile->procProfile(['ft' => 'p2', 's' => 5]);
    if ($profile->calledMethods === []) {
        echo "Test 6 Passed\n";
        $testsPassed++;
    } else {
        echo "Test 6 Failed: Expected [], got " . json_encode($profile->calledMethods) . "\n";
        $testsFailed++;
    }

    echo "\nTests completed: $testsPassed passed, $testsFailed failed.\n";

    return $testsFailed === 0 ? 0 : 1;
}

exit(run_profile_tests());
