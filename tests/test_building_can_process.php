<?php

namespace {
    define('BASIC_MAX', 1);
    define('INNER_MAX', 1);
    define('PLUS_MAX', 1);
    define('ALLOW_ALL_TRIBE', false);
    define('SPEED', 1);

    require_once __DIR__ . '/../GameEngine/Building.php';

    class MockDatabase {
        public $resourceLevels = [];
        public $jobs = [];
        public function getResourceLevel($wid) {
            return $this->resourceLevels[$wid] ?? [];
        }
        public function getJobs($wid) {
            return $this->jobs[$wid] ?? [];
        }
    }

    class MockVillage {
        public $wid = 1;
        public $resarray = [];
    }

    class MockSession {
        public $tribe = 1;
        public $plus = 0;
    }

    class TestBuilding extends Building {
        public $allowWwUpgradeReturn = true;
        public $checkResourceReturn = 4;
        public $meetRequirementReturn = true;
        public $isMaxReturn = false;
        public $isLoopReturn = false;
        public $isCurrentReturn = false;
        public $checkResourceCalled = false;

        public function __construct() {
            // Bypass parent constructor loading logic that requires full DB
            $this->buildArray = [];
        }

        // Mock methods used by canProcess
        public function allowWwUpgrade() {
            return $this->allowWwUpgradeReturn;
        }

        public function checkResource($id, $tid) {
            $this->checkResourceCalled = true;
            return $this->checkResourceReturn;
        }

        public function meetRequirement($id) {
            return $this->meetRequirementReturn;
        }

        public function isMax($id, $tid, $loop = 0) {
            return $this->isMaxReturn;
        }

        public function isLoop($id=0) {
            return $this->isLoopReturn;
        }

        public function isCurrent($id) {
            return $this->isCurrentReturn;
        }

        protected function redirect($tid) {
            throw new Exception("Redirect_$tid");
        }

        protected function invalidAction() {
            throw new Exception("InvalidAction");
        }
    }

    function assertException($callback, $expectedMessagePrefix) {
        try {
            $callback();
            echo "FAIL: Expected exception starting with '$expectedMessagePrefix' but none was thrown.\n";
            exit(1);
        } catch (Exception $e) {
            if (strpos($e->getMessage(), $expectedMessagePrefix) === 0) {
                echo "PASS: Caught expected exception '{$e->getMessage()}'\n";
            } else {
                echo "FAIL: Expected exception starting with '$expectedMessagePrefix' but got '{$e->getMessage()}'\n";
                exit(1);
            }
        }
    }

    function assertNoException($callback, $message = '') {
        try {
            $callback();
            echo "PASS: $message\n";
        } catch (Exception $e) {
            echo "FAIL: Unexpected exception thrown '{$e->getMessage()}' in $message\n";
            exit(1);
        }
    }

    echo "Running Building::canProcess tests...\n";

    // Setup globals
    global $database, $village, $session;
    $database = new MockDatabase();
    $village = new MockVillage();
    $session = new MockSession();

    // Test 1: WW level 51 loop constraint
    $building = new TestBuilding();
    $building->allowWwUpgradeReturn = false;
    // Parameters: $id = 51 (level 51), $tid = 99 (WW)
    assertException(function() use ($building) {
        $building->canProcess(51, 99);
    }, "Redirect_99");

    // Test 2: Invalid Resource Field ID (doesn't exist in resarray)
    $building = new TestBuilding();
    $database->resourceLevels[1] = ['f19t' => 0]; // Valid for later checks
    $village->resarray = []; // Empty, so isset($village->resarray['f19t']) fails
    assertException(function() use ($building) {
        $building->canProcess(1, 19);
    }, "InvalidAction");

    // Test 3: Invalid Placement (building resource fields in village)
    $building = new TestBuilding();
    $village->resarray = ['f20t' => 1];
    $database->resourceLevels[1] = ['f20t' => 0]; // Empty plot
    // $tid = 20 (village building slot), $id = 1 (Woodcutter, resource field type 1)
    assertException(function() use ($building) {
        $building->canProcess(1, 20);
    }, "InvalidAction");

    // Test 4: Type Change Validation
    $building = new TestBuilding();
    $village->resarray = ['f19t' => 5];
    $database->resourceLevels[1] = ['f19t' => 5]; // Currently Sawmill (5)
    // Trying to build Brickyard (6) on slot 19
    assertException(function() use ($building) {
        $building->canProcess(6, 19);
    }, "InvalidAction");

    // Test 5: Walls Validation
    $building = new TestBuilding();
    $village->resarray = ['f40t' => 0];
    $database->resourceLevels[1] = ['f40t' => 0];
    // Trying to build non-wall (e.g. Rally Point 16) in wall slot (40)
    assertException(function() use ($building) {
        $building->canProcess(16, 40);
    }, "InvalidAction");

    // Test 6: Resource Check Failure (redirects to tid if not master builder)
    $building = new TestBuilding();
    $village->resarray = ['f19t' => 5];
    $database->resourceLevels[1] = ['f19t' => 5]; // Existing building upgrade
    $_GET = []; // No master
    $building->checkResourceReturn = 3; // Not enough resources
    assertException(function() use ($building) {
        $building->canProcess(5, 19);
    }, "Redirect_19");

    // Test 7: Master Builder (New Building) - Meet Requirement Fails
    $building = new TestBuilding();
    $village->resarray = ['f19t' => 0];
    $database->resourceLevels[1] = ['f19t' => 0]; // New building
    $_GET = ['master' => 1];
    $building->meetRequirementReturn = false; // Requirements not met
    assertException(function() use ($building) {
        $building->canProcess(5, 19);
    }, "Redirect_19");

    // Test 8: Master Builder (Upgrade) - Is Max
    $building = new TestBuilding();
    $village->resarray = ['f19t' => 5];
    $database->resourceLevels[1] = ['f19t' => 5]; // Existing building
    $_GET = ['master' => 1];
    $building->isMaxReturn = true; // Already max level
    assertException(function() use ($building) {
        $building->canProcess(5, 19);
    }, "Redirect_19");

    // Test 9: Happy Path (New Building)
    $building = new TestBuilding();
    $village->resarray = ['f19t' => 0];
    $database->resourceLevels[1] = ['f19t' => 0]; // New building
    $_GET = []; // No master
    $building->checkResourceReturn = 4; // Enough resources
    assertNoException(function() use ($building) {
        $building->canProcess(5, 19);
    }, "Happy Path (New Building) executed successfully");

    // Test 10: Happy Path (Master Upgrade)
    $building = new TestBuilding();
    $village->resarray = ['f19t' => 5];
    $database->resourceLevels[1] = ['f19t' => 5]; // Existing building
    $_GET = ['master' => 1];
    $building->isMaxReturn = false; // Not max level
    assertNoException(function() use ($building) {
        $building->canProcess(5, 19);
    }, "Happy Path (Master Upgrade) executed successfully");

    echo "All tests passed!\n";
}
