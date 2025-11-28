<?php
use PHPUnit\Framework\TestCase;
use Telefonia\Infra\Logger;

class SingletonTest extends TestCase {
    public function testLoggerIsSingleton(): void {
        $a = Logger::getInstance();
        $b = Logger::getInstance();
        $this->assertSame($a, $b);
    }
}
