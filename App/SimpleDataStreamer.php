<?php

declare(strict_types=1);

namespace App;

use Closure;

final class SimpleDataStreamer
{
    const string STEP = 'step: ';

    private ?Closure $listener = null;

    public static function append(string $msg, array $data = []): void
    {
        self::instance()->add(str_repeat(' ', mb_strlen(self::STEP)) . $msg, $data);
    }

    public static function step(string $msg): void
    {
        self::instance()->add(self::STEP . $msg);
    }

    public static function stop(): void
    {
        self::instance()->end();
    }

    public static function stream(?callable $listener): void
    {
        self::instance()->setListener($listener);
    }

    private function add(string $msg, array $data = []): void
    {
        if ($this->listener instanceof Closure) {
            ($this->listener)($msg, $data);
        }
    }

    private function end(): void
    {
        $this->listener = null;
    }

    private function setListener(?callable $listener): void
    {
        $this->listener = $listener;
    }

    private static function instance(): self
    {
        return app(self::class);
    }
}
