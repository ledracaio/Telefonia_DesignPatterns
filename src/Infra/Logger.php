<?php
namespace Telefonia\Infra;

class Logger {
    private static ?self $instance = null;
    private function __construct() { }
    public static function getInstance(): self {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    public function info(string $msg): void { echo "[INFO] " . $msg . "\n"; }
    public function error(string $msg): void { echo "[ERROR] " . $msg . "\n"; }
}
