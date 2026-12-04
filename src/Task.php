<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode;

use Closure;
use Stringable;

abstract class Task
{
    private static int $part = 1;

    /**
     * @var Closure(int $day, int $part, string $result): void|null
     */
    private static ?Closure $listener = null;

    /**
     * Receives every result a task reports instead of echoing it.
     * Also resets the part counter, so each run starts from part 1.
     *
     * @param Closure(int $day, int $part, string $result): void|null $listener
     */
    final public static function listen(?Closure $listener): void
    {
        self::$listener = $listener;
        self::$part     = 1;
    }

    abstract public static function run(string $file): void;

    protected static function result(Stringable|string|float|int $result): void
    {
        $part = self::$part === 2 ? self::$part-- : self::$part++;

        if (self::$listener !== null) {
            (self::$listener)(static::day(), $part, (string) $result);

            return;
        }

        echo sprintf('Day %02d (Part %d): %s', static::day(), $part, $result), PHP_EOL;
    }

    abstract public static function day(): int;
}
