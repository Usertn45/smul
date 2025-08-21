<?php
// tests/FunctionsTest.php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../functions.php';

class FunctionsTest extends TestCase {
    public function testLoginSuccess() {
        $this->assertTrue(login('admin', 'admin123'));
    }

    public function testLoginFailure() {
        $this->assertFalse(login('admin', 'wrongpass'));
    }
}
?>
