<?php

require_once __DIR__ . '/../GameEngine/Building.php';

function runTest($caseName, $setupGlobals, $expectedResult) {
    // Reset globals
    global $database, $village, $session;

    // We mock the globals as stdClass or anonymous classes
    $database = new class {
        public $buildingByType = [];
        public $wwPlans = [];

        public function getBuildingByType($wid, $type) {
            return $this->buildingByType;
        }

        public function getWWConstructionPlans($uid, $alliance = 0) {
            if ($alliance == 0) {
                return $this->wwPlans['user'] ?? false;
            } else {
                return $this->wwPlans['ally'] ?? false;
            }
        }
    };

    $village = new class {
        public $wid = 1;
        public $resarray = ['f99' => 0];
    };

    $session = new class {
        public $uid = 1;
        public $alliance = 0;
    };

    // Apply setup
    $setupGlobals($database, $village, $session);

    // Create instance without constructor to avoid side effects
    $reflector = new ReflectionClass(Building::class);
    $building = $reflector->newInstanceWithoutConstructor();

    // allowWwUpgrade uses a static $cached variable, so to ensure test isolation
    // we must test each case in a separate process, which is handled below.
    $result = $building->allowWwUpgrade();

    if ($result !== $expectedResult) {
        echo "Test failed: $caseName. Expected " . var_export($expectedResult, true) . ", got " . var_export($result, true) . "\n";
        exit(1);
    } else {
        echo "Test passed: $caseName\n";
    }
}

// Since allowWwUpgrade has a static $cached variable, running multiple tests in the same process will fail.
// We'll read an argument to know which case to run.
$case = $argv[1] ?? 'all';

if ($case === 'all') {
    $cases = ['case1', 'case2', 'case3', 'case4', 'case5', 'case6', 'case7', 'case8'];
    $failed = 0;
    foreach ($cases as $c) {
        exec("php " . escapeshellarg(__FILE__) . " $c", $output, $returnVar);
        echo implode("\n", $output) . "\n";
        if ($returnVar !== 0) $failed = 1;
        $output = [];
    }
    exit($failed);
}

if ($case === 'case1') {
    runTest('Level < 50, User has plan -> true', function($db, $v, $s) {
        $v->resarray['f99'] = 49;
        $db->wwPlans['user'] = true;
    }, true);
} elseif ($case === 'case2') {
    runTest('Level < 50, User no plan -> false', function($db, $v, $s) {
        $v->resarray['f99'] = 49;
        $db->wwPlans['user'] = false;
    }, false);
} elseif ($case === 'case3') {
    runTest('Level < 50 (from progress), User has plan -> true', function($db, $v, $s) {
        $v->resarray['f99'] = 0;
        $db->buildingByType = [['level' => 49]];
        $db->wwPlans['user'] = true;
    }, true);
} elseif ($case === 'case4') {
    runTest('Level >= 50, User has plan, Ally has plan -> true', function($db, $v, $s) {
        $v->resarray['f99'] = 50;
        $s->alliance = 10;
        $db->wwPlans['user'] = true;
        $db->wwPlans['ally'] = true;
    }, true);
} elseif ($case === 'case5') {
    runTest('Level >= 50, User has plan, Ally no plan -> false', function($db, $v, $s) {
        $v->resarray['f99'] = 50;
        $s->alliance = 10;
        $db->wwPlans['user'] = true;
        $db->wwPlans['ally'] = false;
    }, false);
} elseif ($case === 'case6') {
    runTest('Level >= 50, User no plan, Ally has plan -> false', function($db, $v, $s) {
        $v->resarray['f99'] = 50;
        $s->alliance = 10;
        $db->wwPlans['user'] = false;
        $db->wwPlans['ally'] = true;
    }, false);
} elseif ($case === 'case7') {
    runTest('Level < 50 but ongoing upgrade brings it >= 50, User has plan, Ally no plan -> false', function($db, $v, $s) {
        $v->resarray['f99'] = 49;
        $s->alliance = 10;
        $db->buildingByType = [['level' => 50]];
        $db->wwPlans['user'] = true;
        $db->wwPlans['ally'] = false;
    }, false);
} elseif ($case === 'case8') {
    runTest('Level < 50 but ongoing upgrade brings it >= 50, User has plan, Ally has plan -> true', function($db, $v, $s) {
        $v->resarray['f99'] = 49;
        $s->alliance = 10;
        $db->buildingByType = [['level' => 50]];
        $db->wwPlans['user'] = true;
        $db->wwPlans['ally'] = true;
    }, true);
}
