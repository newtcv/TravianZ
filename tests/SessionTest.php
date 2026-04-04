<?php

// Define a constant to prevent Session.php from executing its top-level side effects
define('RUNNING_TESTS', true);

// Include the class to test
require_once __DIR__ . '/../GameEngine/Session.php';

class MockGenerator {
    public function generateRandStr($length) {
        return str_repeat('X', $length);
    }
}

function testSessionChangeChecker() {
    global $generator;

    // Setup global dependencies expected by Session::changeChecker
    $generator = new MockGenerator();

    // Clear session
    $_SESSION = [];

    // Instantiate Session bypassing the constructor to avoid database calls
    $reflector = new ReflectionClass('Session');
    $session = $reflector->newInstanceWithoutConstructor();

    // Call the method under test
    $session->changeChecker();

    // Assertions
    $passed = true;

    if ($session->checker !== 'XXX') {
        echo "FAIL: Expected session->checker to be 'XXX', got '{$session->checker}'\n";
        $passed = false;
    }

    if ($_SESSION['checker'] !== 'XXX') {
        echo "FAIL: Expected \$_SESSION['checker'] to be 'XXX', got '{$_SESSION['checker']}'\n";
        $passed = false;
    }

    if ($session->mchecker !== 'XXXXX') {
        echo "FAIL: Expected session->mchecker to be 'XXXXX', got '{$session->mchecker}'\n";
        $passed = false;
    }

    if ($_SESSION['mchecker'] !== 'XXXXX') {
        echo "FAIL: Expected \$_SESSION['mchecker'] to be 'XXXXX', got '{$_SESSION['mchecker']}'\n";
        $passed = false;
    }

    if ($passed) {
        echo "PASS: changeChecker correctly sets checker and mchecker properties and session values.\n";
    } else {
        exit(1);
    }
}

// Run the test
echo "Running Session::changeChecker tests...\n";
testSessionChangeChecker();
