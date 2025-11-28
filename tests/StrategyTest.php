<?php
use PHPUnit\Framework\TestCase;
use Telefonia\Strategies\BillingContext;
use Telefonia\Strategies\PrepaidStrategy;
use Telefonia\Strategies\PostpaidStrategy;

class StrategyTest extends TestCase {
    public function testStrategySwapChangesCalculation(): void {
        $pre = new PrepaidStrategy();
        $post = new PostpaidStrategy();
        $ctx = new BillingContext($pre);

        $usage = ['data_mb' => 600, 'voice_minutes' => 100];
        $costPre = $ctx->calculate($usage);

        $ctx->setStrategy($post);
        $costPost = $ctx->calculate($usage);

        $this->assertNotEquals($costPre, $costPost);
        $this->assertGreaterThan(0, $costPost);
    }
}
