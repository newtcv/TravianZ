<?php

// Mocking the global session object
$session = new stdClass();
$session->sharedForums = [];

// Require the actual Alliance class
// This requires faking some other files to avoid require errors if any, but Alliance seems to just check autoloader which doesn't do much if not actually instantiating other classes
require_once __DIR__ . '/../GameEngine/Alliance.php';

echo "Running tests for Alliance::isForumAccessible()\n";

$testsPassed = 0;
$testsFailed = 0;

function assertTest($condition, $message) {
    global $testsPassed, $testsFailed;
    if ($condition) {
        echo "✅ PASS: $message\n";
        $testsPassed++;
    } else {
        echo "❌ FAIL: $message\n";
        $testsFailed++;
    }
}

$alliance = new Alliance();

// Test 1: Empty sharedForums
$session->sharedForums = [];
assertTest($alliance->isForumAccessible(1) === false, "Returns false when sharedForums is empty");

// Test 2: sharedForums populated but forumID not present
$session->sharedForums = [
    [
        ['id' => 2],
        ['id' => 3]
    ],
    [
        ['id' => 4]
    ]
];
assertTest($alliance->isForumAccessible(1) === false, "Returns false when forumID is not in sharedForums");

// Test 3: forumID is present in sharedForums
$session->sharedForums = [
    [
        ['id' => 2],
        ['id' => 3]
    ],
    [
        ['id' => 1]
    ]
];
assertTest($alliance->isForumAccessible(1) === true, "Returns true when forumID is present in sharedForums");

// Test 4: forumID is present multiple times (should return true)
$session->sharedForums = [
    [
        ['id' => 1]
    ],
    [
        ['id' => 1]
    ]
];
assertTest($alliance->isForumAccessible(1) === true, "Returns true when forumID is present multiple times");

// Test 5: Handle mixed types and empty arrays gracefully
$session->sharedForums = [
    [],
    [
        ['id' => '1'] // String ID instead of integer
    ]
];
assertTest($alliance->isForumAccessible(1) === true, "Returns true with type coercion (string ID matches int)");

echo "\nTest Results: $testsPassed Passed, $testsFailed Failed\n";
if ($testsFailed > 0) {
    exit(1);
}
