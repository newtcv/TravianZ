<?php

// Define constants used in Profile.php if they aren't already
if (!defined('LOGIN_PW_ERROR')) define('LOGIN_PW_ERROR', 'Login password error');
if (!defined('PASS_MISMATCH')) define('PASS_MISMATCH', 'Password mismatch');
if (!defined('EMAIL_ERROR')) define('EMAIL_ERROR', 'Email error');
if (!defined('SIT_ERROR')) define('SIT_ERROR', 'Sitter error');
if (!defined('VAC_MODE_WRONG_DAYS')) define('VAC_MODE_WRONG_DAYS', 'Vacation mode wrong days');

// Mock classes
class MockDatabase {
    public $updates = [];

    public function login($user, $pw) {
        return $pw === 'correct_old_pw';
    }

    public function updateUserField($uid, $field, $val, $type) {
        $this->updates[] = [$uid, $field, $val, $type];
    }

    public function setDeleting($uid, $val) {
        $this->updates[] = [$uid, 'deleting', $val];
    }

    public function getUserField($user, $field, $type) {
        if ($user === 'sitter_name') return 99;
        if ($user === 'self_name') return 1;
        if ($user === 'existing_sitter') return 88;
        return null;
    }
}

class MockSession {
    public $username = 'testuser';
    public $uid = 1;
    public $userinfo = [
        'email' => 'old@example.com',
        'password' => '', // Will be set in the runner
        'sit1' => 0,
        'sit2' => 88
    ];
}

class MockForm {
    public $errors = [];
    public function addError($field, $msg) { $this->errors[$field] = $msg; }
    public function add($field, $msg) { $this->errors[$field] = $msg; }
    public function returnErrors() { return count($this->errors); }
    public function getErrors() { return $this->errors; }
}

// The test runner logic
if (isset($argv[1])) {
    $testCase = $argv[1];

    global $database, $session, $form;
    $database = new MockDatabase();
    $session = new MockSession();
    $session->userinfo['password'] = password_hash('correct_old_pw', PASSWORD_BCRYPT);
    $form = new MockForm();
    $_SESSION = [];
    $_POST = [];

    // Ensure Profile.php is loaded in the subprocess
    require_once __DIR__ . '/../GameEngine/Profile.php';

    $profile = new Profile();

    register_shutdown_function(function() use (&$database, &$form) {
        $state = [
            'updates' => $database->updates,
            'errors' => $form->errors,
            'session' => $_SESSION,
        ];
        echo "RESULT:" . json_encode($state) . "\n";
    });

    // Test inputs
    $post = json_decode($argv[2], true);
    $_POST = $post;

    $post['ft'] = 'p3';
    $profile->procProfile($post);

    // procProfile should hit updateAccount and call exit;
} else {
    // Master process defining cases and executing them
    $cases = [
        'Password Change - Success' => [
            'pw1' => 'correct_old_pw',
            'pw2' => 'new_pw',
            'pw3' => 'new_pw',
        ],
        'Password Change - Mismatch' => [
            'pw1' => 'correct_old_pw',
            'pw2' => 'new_pw',
            'pw3' => 'wrong_pw',
        ],
        'Password Change - Wrong Old PW' => [
            'pw1' => 'wrong_old_pw',
            'pw2' => 'new_pw',
            'pw3' => 'new_pw',
        ],
        'Email Change - Success' => [
            'email_alt' => 'old@example.com',
            'email_neu' => 'new@example.com',
        ],
        'Email Change - Wrong Old Email' => [
            'email_alt' => 'wrong@example.com',
            'email_neu' => 'new@example.com',
        ],
        'Cancel Deletion - Success' => [
            'del' => 1,
            'del_pw' => 'correct_old_pw',
        ],
        'Cancel Deletion - Wrong PW' => [
            'del' => 1,
            'del_pw' => 'wrong_old_pw',
        ],
        'Set Sitter - Success' => [
            'v1' => 'sitter_name',
        ],
        'Set Sitter - Self' => [
            'v1' => 'self_name',
        ],
        'Set Sitter - Existing Sitter' => [
            'v1' => 'existing_sitter',
        ],
    ];

    $failures = 0;

    echo "Running tests for Profile::updateAccount()...\n\n";

    foreach ($cases as $name => $postParams) {
        echo str_pad("Test: " . $name, 45, '.') . " ";
        $cmd = "php " . escapeshellarg(__FILE__) . " " . escapeshellarg($name) . " " . escapeshellarg(json_encode($postParams));
        $output = [];
        exec($cmd, $output);

        $resultData = null;
        foreach ($output as $line) {
            if (strpos($line, 'RESULT:') === 0) {
                $resultData = json_decode(substr($line, 7), true);
            }
        }

        if ($resultData === null) {
            echo "FAILED (No result data)\n";
            $failures++;
            continue;
        }

        // Assertions based on test case
        $passed = false;
        if ($name === 'Password Change - Success') {
            $passed = (count($resultData['updates']) === 1 && $resultData['updates'][0][1] === 'password' && empty($resultData['errors']));
        } elseif ($name === 'Password Change - Mismatch') {
            $passed = (!empty($resultData['errors']['pw']) && $resultData['errors']['pw'] === PASS_MISMATCH);
        } elseif ($name === 'Password Change - Wrong Old PW') {
            $passed = (!empty($resultData['errors']['pw']) && $resultData['errors']['pw'] === LOGIN_PW_ERROR);
        } elseif ($name === 'Email Change - Success') {
            $passed = (count($resultData['updates']) === 1 && $resultData['updates'][0][1] === 'email' && $resultData['updates'][0][2] === 'new@example.com');
        } elseif ($name === 'Email Change - Wrong Old Email') {
            $passed = (!empty($resultData['errors']['email']) && $resultData['errors']['email'] === EMAIL_ERROR);
        } elseif ($name === 'Cancel Deletion - Success') {
            $passed = (count($resultData['updates']) === 1 && $resultData['updates'][0][1] === 'deleting' && $resultData['updates'][0][2] === 0);
        } elseif ($name === 'Cancel Deletion - Wrong PW') {
            $passed = (!empty($resultData['errors']['del']) && $resultData['errors']['del'] === PASS_MISMATCH);
        } elseif ($name === 'Set Sitter - Success') {
            $passed = (count($resultData['updates']) === 1 && $resultData['updates'][0][1] === 'sit1' && $resultData['updates'][0][2] === 99);
        } elseif ($name === 'Set Sitter - Self') {
            $passed = (empty($resultData['updates']) && empty($resultData['errors']));
        } elseif ($name === 'Set Sitter - Existing Sitter') {
            $passed = (!empty($resultData['errors']['sit']) && $resultData['errors']['sit'] === SIT_ERROR);
        }

        if ($passed) {
            echo "PASSED\n";
        } else {
            echo "FAILED\n";
            echo "  Result: " . print_r($resultData, true) . "\n";
            $failures++;
        }
    }

    echo "\n";
    if ($failures > 0) {
        echo "$failures tests failed!\n";
        exit(1);
    } else {
        echo "All tests passed successfully!\n";
        exit(0);
    }
}
