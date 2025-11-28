<?php
use PHPUnit\Framework\TestCase;
use Telefonia\Decorators\BaseCharge;
use Telefonia\Decorators\ExtraDataAddon;
use Telefonia\Decorators\ZeroRatingAddon;

class DecoratorTest extends TestCase {
    public function testAddonStackingCalculatesSum(): void {
        $base = new BaseCharge(100.0, 'Base');
        $extra = new ExtraDataAddon($base, 20.0);
        $zero = new ZeroRatingAddon($extra);

        $this->assertEquals(120.0, $zero->getAmount());
        $this->assertStringContainsString('ExtraData', $zero->description());
    }
}
