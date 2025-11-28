<?php
namespace Telefonia\Decorators;

class ExtraDataAddon extends AddonDecorator {
    private float $price;
    public function __construct(ChargeInterface $wrapped, float $price) { parent::__construct($wrapped); $this->price = $price; }
    protected function addonAmount(): float { return $this->price; }
    protected function addonDesc(): string { return "ExtraData({$this->price})"; }
}
