<?php
namespace Telefonia\Strategies;

interface PlanStrategyInterface {
    public function calculateCost(array $usage): float;
    public function prorataAdjustment(float $currentCycleCharge, \DateTime $changeDate): float;
}
