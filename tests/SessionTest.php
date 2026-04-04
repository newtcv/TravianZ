<?php

use PHPUnit\Framework\TestCase;

class SessionTest extends TestCase
{
    private $originalGenerator;
    private $originalServerUri;

    protected function setUp(): void
    {
        global $generator;
        $this->originalGenerator = $generator ?? null;
        $this->originalServerUri = $_SERVER['REQUEST_URI'] ?? null;
        $_SERVER['REQUEST_URI'] = '/';
    }

    protected function tearDown(): void
    {
        global $generator;
        $generator = $this->originalGenerator;

        if ($this->originalServerUri !== null) {
            $_SERVER['REQUEST_URI'] = $this->originalServerUri;
        } else {
            unset($_SERVER['REQUEST_URI']);
        }

        unset($_SESSION['checker']);
        unset($_SESSION['mchecker']);
    }

    private function getSessionClassMock()
    {
        if (class_exists('SessionTestMock', false)) {
            return;
        }

        $source = file_get_contents(__DIR__ . '/../GameEngine/Session.php');

        // Strip out includes since we are unit testing and do not want to load the real framework
        $source = preg_replace('/include_once \(.*?\);/', '', $source);
        $source = preg_replace('/include_once ".*?";/', '', $source);

        // Remove the immediate instantiation and execution of the global variables at the bottom of the file
        $source = preg_replace('/\$session\s*=\s*new\s*Session\s*;\s*\$form\s*=\s*new\s*Form\s*;.*/s', '', $source);

        // Remove ob_start and header redirects to avoid PHP errors during test execution
        $source = preg_replace('/ob_start\(\);/', '', $source);
        $source = preg_replace('/header\(.*?\);/', '', $source);
        $source = preg_replace('/if\(\!file_exists.*?exit;\s*}/s', '', $source);

        // Remove use App\Entity\User
        $source = preg_replace('/use App\\\\Entity\\\\User;/', '', $source);

        // Rename the class to avoid any possible conflicts if the real one somehow loads
        $source = preg_replace('/class\s+Session\s*\{/', 'class SessionTestMock {', $source);

        eval('?>' . $source);
    }

    public function testChangeCheckerAssignsRandomStringsToPropertiesAndSession()
    {
        $this->getSessionClassMock();

        // Start a session if not already started to mock $_SESSION
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Mock the global Generator object
        global $generator;
        $generator = new class {
            public function generateRandStr($length) {
                return str_repeat('X', $length);
            }
        };

        // Instantiate Session using reflection to bypass the constructor
        $reflector = new ReflectionClass('SessionTestMock');
        $session = $reflector->newInstanceWithoutConstructor();

        // Clear existing session values if any
        unset($_SESSION['checker']);
        unset($_SESSION['mchecker']);
        $session->checker = null;
        $session->mchecker = null;

        // Call the method under test
        $session->changeChecker();

        // Assert properties were set correctly
        $this->assertEquals('XXX', $session->checker, 'The $checker property should be assigned a 3-character random string.');
        $this->assertEquals('XXXXX', $session->mchecker, 'The $mchecker property should be assigned a 5-character random string.');

        // Assert session variables were set correctly
        $this->assertEquals('XXX', $_SESSION['checker'], 'The $_SESSION["checker"] should be assigned a 3-character random string.');
        $this->assertEquals('XXXXX', $_SESSION['mchecker'], 'The $_SESSION["mchecker"] should be assigned a 5-character random string.');
    }

    public function testChangeCheckerGeneratesDifferentStrings()
    {
        $this->getSessionClassMock();

        // Start a session if not already started to mock $_SESSION
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Mock the global Generator object to return varying strings
        global $generator;
        $generator = new class {
            public function generateRandStr($length) {
                // Return different characters based on length for verification
                return $length === 3 ? 'ABC' : 'DEFGH';
            }
        };

        // Instantiate Session using reflection
        $reflector = new ReflectionClass('SessionTestMock');
        $session = $reflector->newInstanceWithoutConstructor();

        $session->changeChecker();

        // Check if correct random generator methods were called based on length
        $this->assertEquals('ABC', $session->checker);
        $this->assertEquals('DEFGH', $session->mchecker);

        $this->assertEquals('ABC', $_SESSION['checker']);
        $this->assertEquals('DEFGH', $_SESSION['mchecker']);
    }
}
