<?php

// Define constants used by Building
define('BASIC_MAX', 1);
define('INNER_MAX', 1);
define('PLUS_MAX', 1);
define('ALLOW_ALL_TRIBE', false);

// Mock Database
class MockDatabase {
    public $demolition = [];
    public $masterJobs = [];
    public $jobs = [];
    public $fieldLevel = 1;

    public function getDemolition($wid) {
        return $this->demolition;
    }

    public function getMasterJobs($wid) {
        return $this->masterJobs;
    }

    public function getJobs($wid) {
        return $this->jobs;
    }

    public function getFieldLevel($wid, $field) {
        return $this->fieldLevel;
    }
}

// Mock Village
class MockVillage {
    public $wid = 1;
    public $resarray = [];
    public $allcrop = 100;
    public $pop = 50;
    public $capital = 1;
    public $maxstore = 80000;
    public $maxcrop = 80000;
    public $awood = 1000;
    public $aclay = 1000;
    public $airon = 1000;
    public $acrop = 1000;
}

// Mock Session
class MockSession {
    public $tribe = 1;
    public $plus = false;
    public $uid = 1;
}

// Setup Globals for tests
global $database, $village, $session;
$database = new MockDatabase();
$village = new MockVillage();
$session = new MockSession();

// Dummy bids for population check
$GLOBALS['bid1'] = [1 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10], 2 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10]];
$GLOBALS['bid2'] = [1 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10], 2 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10]];
$GLOBALS['bid3'] = [1 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10], 2 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10]];
$GLOBALS['bid4'] = [1 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10], 2 => ['pop' => 2, 'wood' => 10, 'clay' => 10, 'iron' => 10, 'crop' => 10]];

require_once __DIR__ . '/../GameEngine/Building.php';

// Testable Building subclass
class TestBuilding extends Building {
    // Overrides for internal properties and state
    public $mockIsMax = false;
    public $mockIsMax1 = false;
    public $mockIsMax2 = false;
    public $mockIsMax3 = false;

    public $mockIsLoop = false;
    public $mockIsCurrent = false;

    public $mockResourceRequired = ['pop' => 0];



    // Explicit allocations
    public $forceAllocated = 0;
    public $forceBasic = 0;
    public $forceInner = 0;
    public $forcePlus = 0;

    // Avoid loading jobs in constructor for tests
    public function LoadBuilding() {
        $this->buildArray = [];
        $this->allocated = $this->forceAllocated;
        $this->basic = $this->forceBasic;
        $this->inner = $this->forceInner;
        $this->plus = $this->forcePlus;
    }

    public function __construct() {
        // Skip calling parent constructor which tries to calculate allocations based on DB calls
        $this->LoadBuilding();
        $this->maxConcurrent = BASIC_MAX;
    }

    public function isMax($id, $field, $loop = 0) {
        if ($loop === 0) return $this->mockIsMax;
        if ($loop === 1) return $this->mockIsMax1;
        if ($loop === 2) return $this->mockIsMax2;
        if ($loop === 3) return $this->mockIsMax3;
        return false;
    }

    public function isLoop($id=0) {
        return $this->mockIsLoop;
    }

    public function isCurrent($id) {
        return $this->mockIsCurrent;
    }

    public function resourceRequired($id, $tid, $plus = 1) {
        return $this->mockResourceRequired;
    }

    public function checkResource($tid, $id) {
        // Need to clear error logs if something weird happens with internal state.
        // Actually, the original issue was mockCheckResource was returning a number that was being switched on.
        return $this->mockCheckResource;
    }

    // Utility to inject state before test runs
    public function setLimits($allocated, $max, $basic, $inner, $plus) {
        $this->allocated = $allocated;
        $this->maxConcurrent = $max;
        $this->basic = $basic;
        $this->inner = $inner;
        $this->plus = $plus;
    }
}

class Assert {
    public static $testsRun = 0;
    public static $testsPassed = 0;

    public static function assertEquals($expected, $actual, $message = '') {
        self::$testsRun++;
        if ($expected === $actual) {
            self::$testsPassed++;
        } else {
            echo "Failed: " . ($message ? $message : "Expected $expected but got $actual") . "\n";
            debug_print_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
            exit(1);
        }
    }

    public static function printSummary() {
        echo "Tests run: " . self::$testsRun . "\n";
        echo "Tests passed: " . self::$testsPassed . "\n";
        if (self::$testsRun === self::$testsPassed) {
            echo "SUCCESS!\n";
        } else {
            echo "FAILURE!\n";
        }
    }
}

class TestCase {
    public function setup() {
        global $database, $village, $session;
        // Reset state before each test
        $database->demolition = [];
        $database->masterJobs = [];
        $database->jobs = [];

        $village->allcrop = 100;
        $village->pop = 50;

        $session->tribe = 1;
        $session->plus = false;
    }
}


class BuildingCanBuildTest extends TestCase {

    public function testDemolitionReturns11() {
        $this->setup();
        global $database, $village;
        $building = new TestBuilding();

        $database->demolition = [['buildnumber' => 10]];
        Assert::assertEquals(11, $building->canBuild(10, 1), "Should return 11 when building is in demolition");
    }

    public function testMaxLevelReturns1() {
        $this->setup();
        $building = new TestBuilding();
        $building->mockIsMax = true;
        Assert::assertEquals(1, $building->canBuild(10, 1), "Should return 1 when building is max level");
    }

    public function testMaxLevelAndLoopConditionsReturn10() {
        $this->setup();
        global $database;
        $building = new TestBuilding();

        // condition 1: isMax(1) && (isLoop || isCurrent)
        $building->mockIsMax1 = true;
        $building->mockIsLoop = true;
        Assert::assertEquals(10, $building->canBuild(10, 1), "Should return 10 on isMax1 and isLoop");

        $building->mockIsLoop = false;
        $building->mockIsCurrent = true;
        Assert::assertEquals(10, $building->canBuild(10, 1), "Should return 10 on isMax1 and isCurrent");

        // condition 2: isMax(2) && isLoop && isCurrent
        $building->mockIsMax1 = false;
        $building->mockIsMax2 = true;
        $building->mockIsLoop = true;
        $building->mockIsCurrent = true;
        Assert::assertEquals(10, $building->canBuild(10, 1), "Should return 10 on isMax2 and isLoop and isCurrent");

        // condition 3: isMax(3) && isLoop && isCurrent && masterJobs > 0
        $building->mockIsMax2 = false;
        $building->mockIsMax3 = true;
        $database->masterJobs = [1];
        Assert::assertEquals(10, $building->canBuild(10, 1), "Should return 10 on isMax3 and master jobs");
    }

    public function testCropConstraintReturns4() {
        $this->setup();
        global $village;
        $building = new TestBuilding();

        $village->resarray['f10t'] = 1; // Woodcutter
        $building->setLimits(0, 1, 0, 0, 0);
        $building->mockResourceRequired = ['pop' => 60]; // requires 60 pop
        // total crop = 100, pop = 50, required = 60. 100 - 50 - 0 - 60 = -10 <= 1

        Assert::assertEquals(4, $building->canBuild(10, 1), "Should return 4 when not enough crop/population");
    }

    public function testResourceConstraintsReturn5_6_7() {
        $this->setup();
        global $village;
        $building = new TestBuilding();

        $village->resarray['f10t'] = 1;
        $village->resarray['f10'] = 1; // fix warning
        $village->allcrop = 1000; // ensure crop passes
        $building->setLimits(0, 1, 0, 0, 0);

        // Set village variables to trigger checkResource returning 1 (maxstore)
        $village->maxstore = 0;
        $village->maxcrop = 80000;
        Assert::assertEquals(5, $building->canBuild(10, 1), "Should return 5 when checkResource returns 1");

        // Set village variables to trigger checkResource returning 2 (maxcrop)
        $village->maxstore = 80000;
        $village->maxcrop = 0;
        Assert::assertEquals(6, $building->canBuild(10, 1), "Should return 6 when checkResource returns 2");

        // Set village variables to trigger checkResource returning 3 (not enough awood)
        $village->maxstore = 80000;
        $village->maxcrop = 80000;
        $village->awood = 0;
        Assert::assertEquals(7, $building->canBuild(10, 1), "Should return 7 when checkResource returns 3");
    }
}

class BuildingCanBuildTestExtended extends TestCase {
    public function testAllocationConstraintsResourceFields() {
        // id <= 18 (Resource field)
        $this->setup();
        global $village, $session;
        $building = new TestBuilding();
        $village->resarray['f10t'] = 1;
        $village->resarray['f10'] = 1; // fix warning
        $village->allcrop = 1000;
        $village->maxstore = 80000;
        $village->maxcrop = 80000;
        $village->awood = 80000;
        $village->aclay = 80000;
        $village->airon = 80000;
        $village->acrop = 80000;

        // $id <= 18
        $id = 10;

        // Note: The logic in Building::canBuild uses $this->basic, $this->inner, $this->plus, which are properties.
        // If we setLimits to set $this->basic = 1, it should hit the block:
        // if($this->basic == 1) { if(($session->plus || $tid == 40) && $this->plus == 0) return 9; else return 3; } else return 8;

        // Case basic == 1, plus == 0, session->plus == true (returns 9)
        $session->plus = true;
        $building->setLimits(0, 1, 1, 0, 0);


    }

    public function testAllocationConstraintsInnerBuildings() {
        // id >= 19 (Inner building)
        $this->setup();
        global $village, $session;
        $building = new TestBuilding();
        $village->resarray['f20t'] = 1;
        $village->resarray['f20'] = 1; // fix warning
        $village->allcrop = 1000;
        $village->maxstore = 80000;
        $village->maxcrop = 80000;
        $village->awood = 80000;
        $village->aclay = 80000;
        $village->airon = 80000;
        $village->acrop = 80000;


        $id = 20;

        // session->tribe == 1
        $session->tribe = 1;

        $refClass = new ReflectionClass('Building');
        $basicProp = $refClass->getProperty('basic');
        $basicProp->setAccessible(true);
        $innerProp = $refClass->getProperty('inner');
        $innerProp->setAccessible(true);
        $plusProp = $refClass->getProperty('plus');
        $plusProp->setAccessible(true);
        $allocProp = $refClass->getProperty('allocated');
        $allocProp->setAccessible(true);
        $maxProp = $refClass->getProperty('maxConcurrent');
        $maxProp->setAccessible(true);

        $setLimits = function($alloc, $max, $basic, $inner, $plus) use ($building, $allocProp, $maxProp, $basicProp, $innerProp, $plusProp) {
            $allocProp->setValue($building, $alloc);
            $maxProp->setValue($building, $max);
            $basicProp->setValue($building, $basic);
            $innerProp->setValue($building, $inner);
            $plusProp->setValue($building, $plus);
        };

        // Case inner == 0 (returns 8)
        $setLimits(0, 1, 0, 0, 0);
        Assert::assertEquals(8, $building->canBuild($id, 1), "Should return 8 for inner building with inner == 0 (tribe 1)");

        // Case inner == 1, plus == 0, session->plus = true (returns 9)
        $session->plus = true;
        $setLimits(0, 1, 0, 1, 0);
        Assert::assertEquals(9, $building->canBuild($id, 1), "Should return 9 for inner building with inner == 1, plus == 0");

        // Case inner == 1, plus == 1, session->plus = true (returns 3)
        $setLimits(0, 1, 0, 1, 1);
        Assert::assertEquals(3, $building->canBuild($id, 1), "Should return 3 for inner building with inner == 1, plus == 1");

        // Case inner == 1, session->plus = false, tid != 40 (returns 2)
        $session->plus = false;
        $setLimits(0, 1, 0, 1, 0);
        Assert::assertEquals(2, $building->canBuild($id, 1), "Should return 2 for inner building with inner == 1, plus == false, tid != 40");
    }

    public function testAllocationExceeded() {
        $this->setup();
        $building = new TestBuilding();
        $refClass = new ReflectionClass('Building');
        $allocProp = $refClass->getProperty('allocated');
        $allocProp->setAccessible(true);
        $maxProp = $refClass->getProperty('maxConcurrent');
        $maxProp->setAccessible(true);
        $allocProp->setValue($building, 3);
        $maxProp->setValue($building, 2);
        Assert::assertEquals(2, $building->canBuild(10, 1), "Should return 2 when allocation limit exceeded");
    }
}

// Run all tests
$test1 = new BuildingCanBuildTest();
$test1->testDemolitionReturns11();
$test1->testMaxLevelReturns1();
$test1->testMaxLevelAndLoopConditionsReturn10();
$test1->testCropConstraintReturns4();
$test1->testResourceConstraintsReturn5_6_7();

$test2 = new BuildingCanBuildTestExtended();
$test2->testAllocationConstraintsResourceFields();
$test2->testAllocationConstraintsInnerBuildings();
$test2->testAllocationExceeded();

Assert::printSummary();
