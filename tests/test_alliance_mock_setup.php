<?php

// We don't want to actually load GameEngine/Alliance.php's real execution context
// if it tries to load autoloader and crash. Let's see if we can safely include it.
// We'll define dummy classes so GameEngine/Alliance.php can load.
namespace App\Entity {
    class User {
        public static function exists($database, $name) { return true; }
    }
}

namespace {
    define('TB_PREFIX', 's1_');
    define('SERVER', 'http://localhost');
    define('NEW_FUNCTIONS_ALLIANCE_INVITATION', false);

    // Dummy classes for globals
    class Database {
        public function getUserArray($user, $x) { return ['id' => 1, 'username' => 'test', 'alliance' => 1]; }
        public function getUserField($user, $field, $x) { return 'test'; }
    }

    class Session {
        public $uid = 1;
        public $username = 'test';
        public $alliance = 1;
        public $userinfo = ['password' => 'test'];
    }

    class Form {
        public function addError($field, $error) {}
        public function returnErrors() { return 0; }
        public function getErrors() { return []; }
    }

    class Building {
        public function getTypeLevel($id) { return 0; }
    }

    $database = new Database();
    $session = new Session();
    $form = new Form();
    $building = new Building();
    $bid18 = [[ 'attri' => 0 ]];

    // Actually, Alliance.php tries to load autoloader.
    // We can just include Alliance.php inside a mock environment if it fails, or we can mock the functions.
    // Let's create an autoloader.php file temporarily if it doesn't exist, just for the test to pass the inclusion,
    // but the codebase should already have it in the root.
}
