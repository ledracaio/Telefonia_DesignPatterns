<?php
namespace Telefonia\Strategies;

class PostpaidStrategy implements PlanStrategyInterface {
    private float $monthlyFee = 50.0;
    private float $includedDataMb = 500;
    private float $perExtraMb = 0.02;
    private float $perExtraMinute = 0.10;

    public function calculateCost(array $usage): float {
        $extraData = max(0, ($usage['data_mb'] ?? 0) - $this->includedDataMb);
        $dataCost = $extraData * $this->perExtraMb;
        $voiceCost = max(0, ($usage['voice_minutes'] ?? 0)) * $this->perExtraMinute;
        return $this->monthlyFee + $dataCost + $voiceCost;
    }

    public function prorataAdjustment(float $currentCycleCharge, \DateTime $changeDate): float {
        $daysInMonth = (int)$changeDate->format('t');
        $day = (int)$changeDate->format('j');
        $ratio = ($daysInMonth - $day + 1) / $daysInMonth;
        return $this->monthlyFee * $ratio;
    }
}
