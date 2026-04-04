<?php

// Define constants used by Building.php
define('ALLOW_ALL_TRIBE', true);
define('BASIC_MAX', 1);
define('INNER_MAX', 1);
define('PLUS_MAX', 1);
define('SPEED', 1);
define('TB_PREFIX', 's1_');
define('GREAT_WKS', false);
define('CRANNY', 'Cranny');
define('BARRACKS', 'Barracks');

require_once __DIR__ . '/../GameEngine/Building.php';

// Custom exception to interrupt execution before exit()
class TestInterruptException extends Exception {}

// Mock dependencies
class MockSession {
    public $uid = 1;
    public $checker = '12345';
    public $tribe = 1;
    public $plus = 0;
    public $gold = 5;
    public $goldclub = true;
    public $sit = 0;
    public $alliance = 0;

    public function changeChecker() {
        $this->checker = 'changed';
    }
}

class MockVillage {
    public $wid = 1;
    public $master = 0;
    public $capital = 0;
    public $natar = 0;
    public $awood = 10000;
    public $aclay = 10000;
    public $airon = 10000;
    public $acrop = 10000;
    public $maxstore = 100000;
    public $maxcrop = 100000;
    public $allcrop = 1000;
    public $pop = 10;
    public $resarray = [
        'f1' => 1, 'f1t' => 1,
        'f2' => 1, 'f2t' => 2,
        'f3' => 1, 'f3t' => 3,
        'f4' => 1, 'f4t' => 4,
        'f19' => 1, 'f19t' => 19,
        'f20' => 0, 'f20t' => 0,
        'f21' => 0, 'f21t' => 0,
        'f22' => 0, 'f22t' => 0,
        'f23' => 0, 'f23t' => 0,
        'f24' => 0, 'f24t' => 0,
        'f25' => 0, 'f25t' => 0,
        'f26' => 0, 'f26t' => 0,
        'f27' => 0, 'f27t' => 0,
        'f28' => 0, 'f28t' => 0,
        'f29' => 0, 'f29t' => 0,
        'f30' => 0, 'f30t' => 0,
        'f31' => 0, 'f31t' => 0,
        'f32' => 0, 'f32t' => 0,
        'f33' => 0, 'f33t' => 0,
        'f34' => 0, 'f34t' => 0,
        'f35' => 0, 'f35t' => 0,
        'f36' => 0, 'f36t' => 0,
        'f37' => 0, 'f37t' => 0,
        'f38' => 0, 'f38t' => 0,
        'f39' => 0, 'f39t' => 0,
        'f40' => 0, 'f40t' => 0,
        'f99' => 0, 'f99t' => 0,
    ];
}

class MockDatabase {
    public function getJobs($wid) {
        return [];
    }

    public function getResourceLevel($wid) {
        return ['f1' => 1, 'f1t' => 1, 'f19' => 1, 'f19t' => 19, 'f20' => 0, 'f20t' => 0];
    }

    public function removeBuilding($d, $tribe, $wid, $resarray) {
        throw new TestInterruptException('METHOD_CALLED: removeBuilding');
    }

    public function getBuildLock($wid) {
        return true;
    }

    public function releaseBuildLock($wid) {
        return true;
    }

    public function addBuilding($wid, $id, $tid, $loop, $time, $master, $level) {
        throw new TestInterruptException('METHOD_CALLED: addBuilding_tid_' . $tid);
    }

    public function getBuildingByField($wid, $id) {
        return [];
    }

    public function modifyResource($wid, $wood, $clay, $iron, $crop, $mode) {
        return true;
    }

    public function getWWConstructionPlans($uid, $alliance = 0) {
        return false;
    }

    public function getBuildingByType($wid, $type) {
        return [];
    }

    public function getDemolition($wid) {
        return [];
    }

    public function getMasterJobs($wid) {
        return [];
    }

    public function getBuildingTime($id, $tid, $plus, $wid, $resarray) {
        return 100;
    }
}

class MockLogging {
    public function addBuildLog($wid, $type, $level, $mode) {
        return true;
    }
}

// Global setup
$session = new MockSession();
$village = new MockVillage();
$database = new MockDatabase();
$logging = new MockLogging();

// Define $bidX arrays
for ($i = 1; $i <= 40; $i++) {
    $var = 'bid' . $i;
    global $$var;
    $$var = [];
    for ($lvl = 0; $lvl <= 20; $lvl++) {
        $$var[$lvl] = ['wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10, 'pop' => 1, 'cp' => 1, 'time' => 100];
    }
}

class TestBuilding extends Building {
    public function finishAll($redirect_url = '') {
        throw new TestInterruptException('METHOD_CALLED: finishAll');
    }
}

// Instantiate
$building = new TestBuilding();
$building->buildArray = [
    ['id' => 999, 'field' => 1, 'type' => 1, 'master' => 0]
];

$testsRun = 0;
$testsPassed = 0;

function runTestCase($name, $getArray, $expectedExceptionMessage) {
    global $building, $session, $testsRun, $testsPassed;

    // Reset state
    $session->checker = '12345';

    $testsRun++;
    $caught = null;

    // ob_start to absorb any output just in case
    ob_start();
    try {
        $building->procBuild($getArray);
    } catch (TestInterruptException $e) {
        $caught = $e->getMessage();
    }
    ob_end_clean();

    if ($caught === $expectedExceptionMessage) {
        echo "PASS: $name\n";
        $testsPassed++;
    } else {
        echo "FAIL: $name\n";
        echo "Expected exception '$expectedExceptionMessage', got: " . ($caught ?: 'None') . "\n";
    }
}

echo "Running tests for Building::procBuild...\n";

// Case 1: removeBuilding
runTestCase('Remove Building', ['a' => 0, 'c' => '12345', 'd' => 999], 'METHOD_CALLED: removeBuilding');

// Case 2: upgradeBuilding
runTestCase('Upgrade Building', ['a' => 19, 'c' => '12345'], 'METHOD_CALLED: addBuilding_tid_19');

// Case 3: constructBuilding
runTestCase('Construct Building', ['a' => 23, 'c' => '12345', 'id' => 20], 'METHOD_CALLED: addBuilding_tid_23');

// Case 4: master builder addBuilding
runTestCase('Master Builder Add Building', ['master' => 20, 'id' => 20, 'c' => '12345'], 'METHOD_CALLED: addBuilding_tid_20');

// Case 5: finishAll
runTestCase('Finish All Buildings', ['buildingFinish' => 1], 'METHOD_CALLED: finishAll');

// Case 6: no action (wrong checker)
runTestCase('No Action (wrong checker)', ['a' => 1, 'c' => 'wrong'], null);

echo "Tests complete: $testsPassed / $testsRun passed.\n";
if ($testsPassed !== $testsRun) {
    exit(1);
} else {
    exit(0);
}
