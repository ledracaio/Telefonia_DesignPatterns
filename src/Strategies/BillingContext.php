<?php
namespace Telefonia\Strategies;

class BillingContext {
    private PlanStrategyInterface $strategy;
    public function __construct(PlanStrategyInterface $strategy) { $this->strategy = $strategy; }
    public function setStrategy(PlanStrategyInterface $strategy): void { $this->strategy = $strategy; }
    public function calculate(array $usage): float { return $this->strategy->calculateCost($usage); }
    public function prorata(float $currentCharge, \DateTime $changeDate): float { return $this->strategy->prorataAdjustment($currentCharge, $changeDate); }
}
