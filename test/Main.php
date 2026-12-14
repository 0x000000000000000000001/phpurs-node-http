<?php
declare(strict_types=1);

namespace Test\Main;

function setTimeoutImpl(int $ms, callable $effect): void
{
    if (\class_exists(\Revolt\EventLoop::class)) {
        \Revolt\EventLoop::delay($ms / 1000, static function () use ($effect): void {
            $effect();
        });
    } else {
        $effect();
    }
}

function stdout(): object
{
    return new class {
        public function write(mixed $data): bool
        {
            echo (string) $data;
            return true;
        }

        public function end(mixed $data = null): self
        {
            if ($data !== null) {
                echo (string) $data;
            }
            return $this;
        }

        public function on(string $event, callable $cb): self
        {
            return $this;
        }

        public function emit(string $event, mixed ...$args): bool
        {
            return true;
        }
    };
}
