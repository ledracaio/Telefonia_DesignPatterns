<?php
namespace Telefonia\Observers;

class ThresholdNotifier {
    private float $threshold;
    private string $name;
    public function __construct(float $threshold, string $name) { $this->threshold = $threshold; $this->name = $name; }
    public function __invoke(string $event, array $payload): void {
        if ($event !== 'usage.update') return;
        $used = $payload['data_mb_used'] ?? 0;
        $cap = $payload['data_mb_cap'] ?? 1;
        if ($cap <= 0) return;
        $ratio = $used / $cap;
        if ($ratio >= $this->threshold) {
            echo "[Notifier {$this->name}] threshold " . ($this->threshold*100) . "% reached: " . round($ratio*100,2) . "%\n";
        }
    }
}
