<?php
declare(strict_types=1);

interface ObserverInterface
{
    public function handle(string $event, array $payload): void;
}

final class EventDispatcher
{
    private static ?EventDispatcher $instance = null;
    /** @var array<string, ObserverInterface[]> */
    private array $listeners = [];

    private function __construct()
    {
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function attach(string $event, ObserverInterface $observer): void
    {
        $this->listeners[$event][] = $observer;
    }

    public function dispatch(string $event, array $payload = []): void
    {
        foreach ($this->listeners[$event] ?? [] as $observer) {
            $observer->handle($event, $payload);
        }
    }
}
