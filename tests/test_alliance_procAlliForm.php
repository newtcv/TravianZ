<?php

require_once __DIR__ . '/test_alliance_mock_setup.php';
require_once __DIR__ . '/../GameEngine/Alliance.php';

class TestAlliance extends Alliance {
    public $calledMethods = [];

    protected function createAlliance($post) {
        $this->calledMethods[] = 'createAlliance';
    }

    protected function changediplomacy($post) {
        $this->calledMethods[] = 'changediplomacy';
    }

    protected function changeUserPermissions($post) {
        $this->calledMethods[] = 'changeUserPermissions';
    }

    protected function kickAlliUser($post) {
        $this->calledMethods[] = 'kickAlliUser';
    }

    public function sendInvite($post) {
        $this->calledMethods[] = 'sendInvite';
    }

    protected function updateAlliProfile($post) {
        $this->calledMethods[] = 'updateAlliProfile';
    }

    protected function quitally($post) {
        $this->calledMethods[] = 'quitally';
    }

    protected function changeAliName($post) {
        $this->calledMethods[] = 'changeAliName';
    }
}

function runTests() {
    $tests = [
        [
            'name' => 'Test createAlliance',
            'post' => ['ft' => 'ali1'],
            'expected' => ['createAlliance']
        ],
        [
            'name' => 'Test changediplomacy',
            'post' => ['dipl' => 1, 'a_name' => 'test'],
            'expected' => ['changediplomacy']
        ],
        [
            'name' => 'Test changeUserPermissions',
            'post' => ['s' => 1, 'o' => 1],
            '_post' => ['a' => 1],
            'expected' => ['changeUserPermissions']
        ],
        [
            'name' => 'Test kickAlliUser',
            'post' => ['s' => 1, 'o' => 2],
            '_post' => ['a_user' => 1],
            'expected' => ['kickAlliUser']
        ],
        [
            'name' => 'Test sendInvite',
            'post' => ['s' => 1, 'o' => 4],
            '_post' => ['a' => 4],
            'expected' => ['sendInvite']
        ],
        [
            'name' => 'Test updateAlliProfile',
            'post' => ['s' => 1, 'o' => 3],
            'expected' => ['updateAlliProfile']
        ],
        [
            'name' => 'Test quitally',
            'post' => ['s' => 1, 'o' => 11],
            'expected' => ['quitally']
        ],
        [
            'name' => 'Test changeAliName',
            'post' => ['s' => 1, 'o' => 100],
            'expected' => ['changeAliName']
        ],
    ];

    $failed = 0;

    foreach ($tests as $test) {
        $alliance = new TestAlliance();

        if (isset($test['_post'])) {
            $_POST = $test['_post'];
        } else {
            $_POST = [];
        }

        $alliance->procAlliForm($test['post']);

        $diff = array_diff($test['expected'], $alliance->calledMethods);
        $diff2 = array_diff($alliance->calledMethods, $test['expected']);

        if (empty($diff) && empty($diff2)) {
            echo "PASS: {$test['name']}\n";
        } else {
            echo "FAIL: {$test['name']}\n";
            echo "Expected: " . implode(', ', $test['expected']) . "\n";
            echo "Got: " . implode(', ', $alliance->calledMethods) . "\n";
            $failed++;
        }
    }

    if ($failed > 0) {
        exit(1);
    } else {
        echo "All tests passed.\n";
        exit(0);
    }
}

runTests();
