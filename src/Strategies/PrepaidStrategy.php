<?php
namespace Telefonia\Strategies;

class PrepaidStrategy implements PlanStrategyInterface {
    private float $perMb = 0.01;
    private float $perMinute = 0.05;

    public function calculateCost(array $usage): float {
        $dataCost = ($usage['data_mb'] ?? 0) * $this->perMb;
        $voiceCost = ($usage['voice_minutes'] ?? 0) * $this->perMinute;
        return $dataCost + $voiceCost;
    }

    public function prorataAdjustment(float $currentCycleCharge, \DateTime $changeDate): float {
        return 0.0; // simplificado para pré-pago
    }
}
