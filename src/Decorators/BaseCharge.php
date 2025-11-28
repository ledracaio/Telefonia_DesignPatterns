<?php
namespace Telefonia\Decorators;

class BaseCharge implements ChargeInterface {
    private float $amount;
    private string $desc;
    public function __construct(float $amount, string $desc = 'Base') { $this->amount = $amount; $this->desc = $desc; }
    public function getAmount(): float { return $this->amount; }
    public function description(): string { return $this->desc; }
}
