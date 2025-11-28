<?php
require __DIR__ . '/../vendor/autoload.php';

use Telefonia\Strategies\BillingContext;
use Telefonia\Strategies\PostpaidStrategy;
use Telefonia\Decorators\BaseCharge;
use Telefonia\Decorators\ExtraDataAddon;
use Telefonia\Decorators\ZeroRatingAddon;
use Telefonia\Observers\Subject;
use Telefonia\Observers\ThresholdNotifier;
use Telefonia\Infra\Logger;

echo "=== Telefonia - Demo CLI ===\n";

$logger = Logger::getInstance();
$logger->info("Iniciando demo CLI");

$billing = new BillingContext(new PostpaidStrategy());

echo "Fluxo: usuário com plano postpaid consome 600MB e 100 minutos.\n";
$usage = ['data_mb' => 600, 'voice_minutes' => 100];
$base = $billing->calculate($usage);

$baseCharge = new BaseCharge($base, 'PlanCharge');
$withExtra = new ExtraDataAddon($baseCharge, 15.0);
$withZero = new ZeroRatingAddon($withExtra);

echo "Valor base: R$ " . number_format($base,2) . "\n";
echo "Valor com add-ons: R$ " . number_format($withZero->getAmount(),2) . " (" . $withZero->description() . ")\n";

// Observers demo
$subject = new Subject();
$subject->attach(new ThresholdNotifier(0.8, 'User80'));
$subject->attach(new ThresholdNotifier(1.0, 'User100'));

echo "Simulando atualizações de uso...\n";
$subject->setState(['data_mb_used' => 450, 'data_mb_cap' => 500]);
$subject->setState(['data_mb_used' => 500, 'data_mb_cap' => 500]);

echo "\nDesenvolvido por: Caio Augusto Ledra\n";
$logger->info("Demo finalizada");
