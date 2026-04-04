<?php

use PHPUnit\Framework\TestCase;

class SessionTest extends TestCase {

    private $obLevel;

    protected function setUp(): void {
        parent::setUp();
        $this->obLevel = ob_get_level();

        $constants = [
            'DB_HOST' => 'localhost', 'DB_USER' => 'root', 'DB_PASS' => '', 'DB_NAME' => 'travianz',
            'SERVER_WEB_ROOT' => false, 'TRACK_USR' => false, 'BANNED' => 0, 'MODERATOR' => 1,
            'LANG' => 'en', 'SQL_SERVER' => 'localhost', 'SQL_USER' => 'root', 'SQL_PASS' => '',
            'SQL_DB' => 'travianz', 'TB_PREFIX' => 's1_', 'USRNM_MIN_LENGTH' => 3, 'USRNM_MAX_LENGTH' => 15,
            'PW_MIN_LENGTH' => 4, 'PW_MAX_LENGTH' => 20, 'SERVER_NAME' => 'TravianZ', 'COMMENCE' => time(),
            'REG_OPEN' => true, 'WORLD_MAX' => 400, 'TIMEZONE' => 'Europe/London', 'OASIS_WOOD_MULTIPLIER' => 1,
            'OASIS_CLAY_MULTIPLIER' => 1, 'OASIS_IRON_MULTIPLIER' => 1, 'OASIS_CROP_MULTIPLIER' => 1,
            'SPEED' => 1, 'TS_THRESHOLD' => 100, 'INCREASE_SPEED' => 1, 'CRANNY_CAPACITY' => 1,
            'TRAPPER_CAPACITY' => 1, 'TRADER_CAPACITY' => 1, 'STORAGE_BASE' => 1000, 'STORAGE_MULTIPLIER' => 1,
            'MEDALINTERVAL' => 1, 'LIMIT_MAILBOX' => false, 'MAX_MAIL' => 50, 'AUTH_EMAIL' => false,
            'CFM_ADMIN_ACT' => false, 'AUTH' => 1, 'USER' => 2, 'MULTIHUNTER' => 8, 'ADMIN' => 9,
            'TEST_MODE' => true
        ];

        foreach ($constants as $key => $value) {
            if (!defined($key)) {
                define($key, $value);
            }
        }

        // We set up dummy arrays to prevent warnings from global code in Session.php
        if (!isset($_SERVER['REQUEST_URI'])) {
            $_SERVER['REQUEST_URI'] = '/';
        }

        // Reset globals before each test
        $GLOBALS['database'] = $this->getMockBuilder(\stdClass::class)->addMethods(['sendPendingMessages', 'return_link'])->getMock();
        $GLOBALS['database']->method('sendPendingMessages')->willReturn(null);
        $GLOBALS['database']->method('return_link')->willReturn(null);
        $GLOBALS['generator'] = $this->createMock(\stdClass::class);
        $GLOBALS['logging'] = $this->createMock(\stdClass::class);

        $_SERVER['REMOTE_ADDR'] = '127.0.0.1';
    }

    protected function tearDown(): void {
        unset($GLOBALS['generator']);
        unset($GLOBALS['logging']);
        // Keep the database global so the shutdown function doesn't crash on null
        $GLOBALS['database'] = $this->getMockBuilder(\stdClass::class)->addMethods(['sendPendingMessages', 'return_link'])->getMock();
        $GLOBALS['database']->method('sendPendingMessages')->willReturn(null);
        $GLOBALS['database']->method('return_link')->willReturn(null);
        // Clean up output buffers created by Session.php requiring ob_start()
        while (ob_get_level() > $this->obLevel) {
            ob_end_clean();
        }
        parent::tearDown();
    }

    public function testLoginNormalUser() {
        $database = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['escape', 'getUserFields', 'getVillage', 'getUserArray', 'getVillagesID', 'getSharedForums', 'updateActiveUser', 'updateUserField', 'sendPendingMessages', 'GetOnline'])
            ->getMock();

        $generator = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['generateRandID', 'generateRandStr'])
            ->getMock();

        $logging = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['addLoginLog'])
            ->getMock();

        $GLOBALS['database'] = $database;
        $GLOBALS['generator'] = $generator;
        $GLOBALS['logging'] = $logging;

        $username = 'testuser';
        $sanitized_username = 'testuser_sanitized';

        $generator->expects($this->once())->method('generateRandID')->willReturn('randid123');
        $generator->expects($this->exactly(2))->method('generateRandStr')
            ->willReturnOnConsecutiveCalls('chk', 'mchk1');

        $database->expects($this->once())->method('escape')->with($username)->willReturn($sanitized_username);

        $database->expects($this->exactly(2))
            ->method('getUserFields')
            ->willReturnCallback(function($user, $fields, $unknown, $is_array=false) use ($sanitized_username) {
                if ($fields === 'quest, id') {
                    return ["quest" => 5, "id" => 2];
                }
                return ["id" => 2, "village_select" => 100];
            });

        $database->expects($this->once())
            ->method('getVillage')
            ->with(100)
            ->willReturn(['wref' => 200]);

        // Mock for PopulateVar()
        $database->expects($this->once())
            ->method('getUserArray')
            ->with($username, 0)
            ->willReturn([
                'username' => $username,
                'id' => 2,
                'gpack' => '',
                'access' => 2,
                'plus' => 0,
                'goldclub' => 0,
                'tribe' => 1,
                'alliance' => 0,
                'sit1' => 0,
                'sit2' => 0,
                'cp' => 100,
                'gold' => 10,
                'oldrank' => 0,
                'ok' => 1,
                'b1' => 0, 'b2' => 0, 'b3' => 0, 'b4' => 0
            ]);

        $database->expects($this->once())->method('getVillagesID')->with(2)->willReturn([200]);
        $database->expects($this->once())->method('getSharedForums')->with(2, 0)->willReturn([]);

        // Active user
        $database->expects($this->once())->method('updateActiveUser')->with($sanitized_username, $this->anything());
        $database->expects($this->once())->method('updateUserField')->with($sanitized_username, "sessid", 'randid123', 0);

        $logging->expects($this->once())->method('addLoginLog')->with(2, '127.0.0.1');

        // We mock Session using a test double
        // We need to require the class but not instantiate the global one immediately
        // so we can test the isolated method
        require_once 'GameEngine/Session.php';

        $session = $this->getMockBuilder(\Session::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['redirectAndExit', 'CheckHeroReal'])
            ->getMock();

        $session->expects($this->once())->method('CheckHeroReal');
        $session->expects($this->once())->method('redirectAndExit')->with('dorf1.php');

        $session->Login($username);

        $this->assertTrue($session->logged_in);
        $this->assertEquals('randid123', $_SESSION['sessid']);
        $this->assertEquals($username, $_SESSION['username']);
        $this->assertEquals('chk', $_SESSION['checker']);
        $this->assertEquals('mchk1', $_SESSION['mchecker']);
        $this->assertEquals(5, $_SESSION['qst']);
        $this->assertEquals(200, $_SESSION['wid']);
    }

    public function testLoginSupportUser() {
        $database = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['escape', 'getUserFields', 'getVillage', 'getUserArray', 'getVillagesID', 'getSharedForums', 'updateActiveUser', 'updateUserField', 'sendPendingMessages'])
            ->getMock();

        $generator = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['generateRandID', 'generateRandStr'])
            ->getMock();

        $logging = $this->getMockBuilder(\stdClass::class)
            ->addMethods(['addLoginLog'])
            ->getMock();

        $GLOBALS['database'] = $database;
        $GLOBALS['generator'] = $generator;
        $GLOBALS['logging'] = $logging;

        $username = 'Support';
        $sanitized_username = 'Support';

        $generator->expects($this->once())->method('generateRandID')->willReturn('randid_admin');
        $generator->expects($this->exactly(2))->method('generateRandStr')
            ->willReturnOnConsecutiveCalls('ca1', 'ca234');

        $database->expects($this->once())->method('escape')->with($username)->willReturn($sanitized_username);

        $database->expects($this->exactly(2))
            ->method('getUserFields')
            ->willReturnCallback(function($user, $fields, $unknown, $is_array=false) use ($sanitized_username) {
                if ($fields === 'quest, id') {
                    return ["quest" => 0, "id" => 1];
                }
                return ["id" => 1, "village_select" => 0];
            });

        // The PopulateVar, getVillage, updateActiveUser, updateUserField shouldn't be called for ID == 1
        $database->expects($this->never())->method('getVillage');
        $database->expects($this->never())->method('getUserArray');
        $database->expects($this->never())->method('updateActiveUser');
        $database->expects($this->never())->method('updateUserField');

        $logging->expects($this->once())->method('addLoginLog')->with(1, '127.0.0.1');

        require_once 'GameEngine/Session.php';

        $session = $this->getMockBuilder(\Session::class)
            ->disableOriginalConstructor()
            ->onlyMethods(['redirectAndExit'])
            ->getMock();

        $session->expects($this->once())->method('redirectAndExit')->with('nachrichten.php');

        $session->Login($username);

        $this->assertTrue($session->logged_in);
        $this->assertEquals('randid_admin', $_SESSION['sessid']);
        $this->assertEquals($username, $_SESSION['username']);
        $this->assertEquals('ca1', $_SESSION['checker']);
        $this->assertEquals('ca234', $_SESSION['mchecker']);
        $this->assertEquals(0, $_SESSION['qst']);
    }
}
