<?php

require_once __DIR__ . '/../GameEngine/Alliance.php';

// Simple assert functions
function assertEquals($expected, $actual, $message = '') {
    if ($expected !== $actual) {
        throw new Exception("Assertion Failed. Expected: " . print_r($expected, true) . "\nActual: " . print_r($actual, true) . "\nMessage: $message");
    }
}

class MockDatabase {
    // Array to hold predefined responses
    public $responses = [];

    public function aExist($alliance, $field) {
        return $this->responses['aExist'][$alliance] ?? false;
    }

    public function diplomacyExistingRelationships($alliance) {
        return $this->responses['diplomacy'][$alliance] ?? [];
    }

    public function getAllianceID($allianceName) {
        return $this->responses['getAllianceID'][$allianceName] ?? null;
    }

    public function getUserAllianceID($user) {
        return $this->responses['getUserAllianceID'][$user] ?? 0;
    }

    public function getUserField($user, $field, $mode) {
        if ($field == 'username') {
            return $this->responses['getUserField_username'][$user] ?? '[?]';
        }
        if ($field == 'id') {
            return $this->responses['getUserField_id'][$user] ?? null;
        }
        return null;
    }
}

class MockSession {
    public $alliance = 1;
    public $uid = 1;
}

class AllianceTest {

    public function run() {
        $methods = get_class_methods($this);
        $passed = 0;
        $failed = 0;

        foreach ($methods as $method) {
            if (strpos($method, 'test') === 0) {
                try {
                    $this->setUp();
                    $this->$method();
                    echo "✅ $method passed.\n";
                    $passed++;
                } catch (Exception $e) {
                    echo "❌ $method failed: " . $e->getMessage() . "\n";
                    $failed++;
                }
            }
        }

        echo "\nTest Results: $passed Passed, $failed Failed.\n";
        if ($failed > 0) {
            exit(1);
        }
    }

    private function setUp() {
        global $database, $session;
        $database = new MockDatabase();
        $session = new MockSession();
        $session->alliance = 1;
        $session->uid = 1;
    }

    public function testHappyPath() {
        global $database;
        $database->responses = [
            'aExist' => [10 => true],
            'diplomacy' => [10 => []],
            'getAllianceID' => ['Ally11' => 11],
            'getUserAllianceID' => [100 => 2, 101 => 2],
            'getUserField_username' => [100 => 'User100'],
            'getUserField_id' => ['User101' => 101]
        ];

        // Mocks for Ally11 checking in diplomacy
        $database->responses['diplomacy'][11] = [];
        $database->responses['diplomacy'][2] = [];

        $alliance = new Alliance();
        $result = $alliance->createForumVisiblity(
            [10], // alliancesID
            ['Ally11'], // alliancesName
            [100], // usersID
            ['User101'] // usersName
        );

        assertEquals('10,11', $result['alliances'], 'Alliances should be correctly parsed');
        assertEquals('100,101', $result['users'], 'Users should be correctly parsed');
    }

    public function testDeduplication() {
        global $database;
        $database->responses = [
            'aExist' => [10 => true],
            'diplomacy' => [10 => []],
            'getAllianceID' => ['Ally10' => 10], // Resolves to same ID
            'getUserAllianceID' => [100 => 2],
            'getUserField_username' => [100 => 'User100'],
            'getUserField_id' => ['User100' => 100] // Resolves to same ID
        ];

        $database->responses['diplomacy'][2] = [];

        $alliance = new Alliance();
        $result = $alliance->createForumVisiblity(
            [10], // alliancesID
            ['Ally10'], // alliancesName - same as ID
            [100], // usersID
            ['User100'] // usersName - same as ID
        );

        assertEquals('10', $result['alliances'], 'Alliances should be deduplicated');
        assertEquals('100', $result['users'], 'Users should be deduplicated');
    }

    public function testFiltersSessionAllianceAndUid() {
        global $database, $session;
        // Session alliance is 1, UID is 1
        $database->responses = [
            'aExist' => [1 => true, 10 => true],
            'diplomacy' => [1 => [], 10 => []],
            'getAllianceID' => ['MyAlly' => 1],
            'getUserAllianceID' => [1 => 1, 100 => 2], // user 1 is in alliance 1
            'getUserField_username' => [1 => 'Me', 100 => 'Other'],
            'getUserField_id' => ['Me' => 1]
        ];

        $database->responses['diplomacy'][2] = [];

        $alliance = new Alliance();
        $result = $alliance->createForumVisiblity(
            [1, 10], // 1 should be filtered
            ['MyAlly'], // 1 should be filtered
            [1, 100], // 1 should be filtered
            ['Me'] // 1 should be filtered
        );

        assertEquals('10', $result['alliances'], 'Own alliance should be filtered out');
        assertEquals('100', $result['users'], 'Own user should be filtered out');
    }

    public function testFiltersDiplomacyAndInvalid() {
         global $database;
         $database->responses = [
            'aExist' => [10 => true, 11 => false], // 11 doesn't exist
            'diplomacy' => [10 => ['existing_pact']], // 10 has diplomacy
            'getAllianceID' => ['BadAlly' => null],
            'getUserAllianceID' => [100 => 2, 101 => 0], // 101 has no alliance
            'getUserField_username' => [100 => '[?]'], // Invalid username
            'getUserField_id' => ['BadUser' => null]
        ];

        $database->responses['diplomacy'][2] = [];

        $alliance = new Alliance();
        $result = $alliance->createForumVisiblity(
            [10, 11], // 10 has diplomacy, 11 doesn't exist
            ['BadAlly'], // Resolves to null
            [100, 101], // 100 has invalid username, 101 has no alliance
            ['BadUser'] // Resolves to null
        );

        assertEquals('', $result['alliances'], 'Invalid/diplomacy alliances should be filtered');
        assertEquals('', $result['users'], 'Invalid users should be filtered');
    }

    public function testEmptyInputs() {
        $alliance = new Alliance();
        $result = $alliance->createForumVisiblity(
            [], // alliancesID
            [], // alliancesName
            [], // usersID
            [] // usersName
        );

        assertEquals('', $result['alliances'], 'Empty alliances should return empty string');
        assertEquals('', $result['users'], 'Empty users should return empty string');

        $result2 = $alliance->createForumVisiblity(
            ['', null], // alliancesID
            ['', null], // alliancesName
            ['', null], // usersID
            ['', null] // usersName
        );

        assertEquals('', $result2['alliances'], 'Null/empty alliances should return empty string');
        assertEquals('', $result2['users'], 'Null/empty users should return empty string');
    }
}

$test = new AllianceTest();
$test->run();
