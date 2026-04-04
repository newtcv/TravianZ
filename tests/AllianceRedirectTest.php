<?php

use PHPUnit\Framework\TestCase;

class AllianceRedirectTest extends TestCase
{
    private $serverScript;

    protected function setUp(): void
    {
        // We will run php-cgi to capture headers.
        $this->serverScript = __DIR__ . '/_alliance_redirect_test_' . uniqid() . '.php';
        file_put_contents($this->serverScript, '<?php
            require_once "' . __DIR__ . '/../autoloader.php";
            require_once "' . __DIR__ . '/../GameEngine/Alliance.php";
            $alliance = new Alliance();
            $alliance->redirect($_GET);
            echo "SHOULD_NOT_EXECUTE";
        ');
    }

    protected function tearDown(): void
    {
        if (file_exists($this->serverScript)) {
            unlink($this->serverScript);
        }
    }

    /**
     * @dataProvider redirectProvider
     */
    public function testRedirect($get, $expectedLocation)
    {
        $query = http_build_query($get);

        $descriptorspec = [
            0 => ["pipe", "r"],  // stdin
            1 => ["pipe", "w"],  // stdout
            2 => ["pipe", "w"]   // stderr
        ];

        $env = [
            'QUERY_STRING' => $query,
            'REQUEST_METHOD' => 'GET',
            'SCRIPT_FILENAME' => $this->serverScript,
            'REDIRECT_STATUS' => '200'
        ];

        $process = proc_open('php-cgi', $descriptorspec, $pipes, null, $env);

        $this->assertIsResource($process, 'Failed to start php-cgi process');

        $stdout = stream_get_contents($pipes[1]);
        $stderr = stream_get_contents($pipes[2]);

        fclose($pipes[0]);
        fclose($pipes[1]);
        fclose($pipes[2]);

        proc_close($process);

        // Verify exit was called
        $this->assertStringNotContainsString("SHOULD_NOT_EXECUTE", $stdout, "Method did not exit properly");

        // The first part of stdout contains headers
        $location = null;
        $headers = explode("\r\n", $stdout);
        foreach ($headers as $header) {
            if (stripos($header, 'Location:') === 0) {
                $location = trim(substr($header, 9));
                break;
            }
        }

        $this->assertEquals($expectedLocation, $location, "Redirect failed for GET params: " . print_r($get, true) . "\nStderr: " . $stderr . "\nStdout: " . $stdout);
    }

    public function redirectProvider()
    {
        return [
            'Empty GET array' => [[], 'allianz.php?s=2'],
            'With fid only' => [['fid' => 5], 'allianz.php?s=2&fid=5'],
            'With empty fid' => [['fid' => ''], 'allianz.php?s=2'],
            'With fid and admin pos' => [['fid' => 5, 'admin' => 'pos'], 'allianz.php?s=2&admin=switch_admin'],
            'With fid and other admin' => [['fid' => 5, 'admin' => 'something'], 'allianz.php?s=2&fid=5&admin=switch_admin'],
            'Only admin switch' => [['admin' => 'switch'], 'allianz.php?s=2&admin=switch_admin'],
            'Empty admin switch' => [['admin' => ''], 'allianz.php?s=2'],
        ];
    }
}
