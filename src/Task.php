<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode;

use Closure;
use Stringable;

abstract class Task
{
    private static int $part = 0;

    private static ?int $only = null;

    /**
     * @var Closure(int $day, int $part, string $result): void|null
     */
    private static ?Closure $listener = null;

    /**
     * Receives every result a task reports instead of echoing it.
     * Also resets the part counter, so each run starts from part 1.
     *
     * With $only, the other part is neither evaluated nor reported, and the run stops once $only is reported.
     *
     * @param Closure(int $day, int $part, string $result): void|null $listener
     */
    final public static function listen(?Closure $listener, ?int $only = null): void
    {
        self::$listener = $listener;
        self::$part     = 0;
        self::$only     = $only;
    }

    final protected static function wants(int $part): bool
    {
        return self::$only === null || self::$only === $part;
    }

    /**
     * Default flow for solutions that implement parse(), partOne() and, when the day has one, partTwo().
     * Each part receives the parsed input and nothing else; solutions with a different shape override run().
     */
    public static function run(string $file): void
    {
        $input = static::parse($file);

        self::result(static fn (): Stringable|string|float|int|null => static::partOne($input), 1);

        if (method_exists(static::class, 'partTwo')) {
            self::result(static fn (): Stringable|string|float|int|null => static::partTwo($input), 2);
        }
    }

    protected static function result(Closure|Stringable|string|float|int|null $result, ?int $part = null): void
    {
        $part ??= self::$part % 2 + 1;

        self::$part = $part;

        if (!self::wants($part)) {
            return;
        }

        if ($result instanceof Closure) {
            $result = $result();
        }

        if ($result === null) {
            return;
        }

        if (self::$listener !== null) {
            (self::$listener)(static::day(), $part, (string) $result);
        } else {
            echo sprintf('Day %02d (Part %d): %s', static::day(), $part, $result), PHP_EOL;
        }

        if (self::$only !== null) {
            throw new PartDone();
        }
    }

    abstract public static function day(): int;
}
