<?php
namespace Telefonia\Decorators;

class ZeroRatingAddon extends AddonDecorator {
    protected function addonAmount(): float { return 0.0; }
    protected function addonDesc(): string { return 'ZeroRating'; }
}
