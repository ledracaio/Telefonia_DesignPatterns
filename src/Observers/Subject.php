<?php
namespace Telefonia\Observers;

class Subject {
    private array $observers = [];
    public function attach(callable $observer): void { $this->observers[] = $observer; }
    public function detach(callable $observer): void {
        foreach ($this->observers as $k => $obs) {
            if ($obs === $observer) unset($this->observers[$k]);
        }
    }
    public function notify(string $event, array $payload = []): void {
        foreach ($this->observers as $obs) { $obs($event, $payload); }
    }
    public function setState(array $state): void { $this->notify('usage.update', $state); }
}
