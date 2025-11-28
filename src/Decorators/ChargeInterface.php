<?php
namespace Telefonia\Decorators;

interface ChargeInterface {
    public function getAmount(): float;
    public function description(): string;
}
