<?php
use PHPUnit\Framework\TestCase;
use Telefonia\Observers\Subject;
use Telefonia\Observers\ThresholdNotifier;

class ObserverTest extends TestCase {
    public function testObserversReceiveNotifications(): void {
        $subject = new Subject();
        $calls = [];
        $subject->attach(function($event,$payload) use (&$calls) { $calls[] = [$event,$payload]; });
        $subject->setState(['data_mb_used' => 100, 'data_mb_cap' => 200]);
        $this->assertCount(1, $calls);
        $this->assertEquals('usage.update', $calls[0][0]);
    }

    public function testThresholdNotifierOutputsWhenReached(): void {
        $subject = new Subject();
        $captured = '';
        // capture echo
        ob_start();
        $subject->attach(new ThresholdNotifier(0.8, 'T80'));
        $subject->setState(['data_mb_used' => 450, 'data_mb_cap' => 500]);
        $captured = ob_get_clean();
        $this->assertStringContainsString('threshold 80% reached', $captured);
    }
}
