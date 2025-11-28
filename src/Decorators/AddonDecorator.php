<?php
namespace Telefonia\Decorators;

abstract class AddonDecorator implements ChargeInterface {
    protected ChargeInterface $wrapped;
    public function __construct(ChargeInterface $wrapped) { $this->wrapped = $wrapped; }
    public function getAmount(): float { return $this->wrapped->getAmount() + $this->addonAmount(); }
    public function description(): string { return $this->wrapped->description() . ' + ' . $this->addonDesc(); }
    abstract protected function addonAmount(): float;
    abstract protected function addonDesc(): string;
}
