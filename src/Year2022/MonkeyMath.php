<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MonkeyMath extends Task
{
    private static array $jobs   = [];
    private static array $values = [];

    public static function run(string $file): void
    {
        self::$jobs   = [];
        self::$values = [];

        foreach (File::lines($file) as $line) {
            [$name, $job] = explode(': ', trim($line));

            self::$jobs[$name] = is_numeric($job) ? (int) $job : explode(' ', $job);
        }

        self::result(self::evaluate('root'));

        [$left, , $right] = self::$jobs['root'];

        self::result(
            self::dependsOnHuman($left)
                ? self::solve($left, self::evaluate($right))
                : self::solve($right, self::evaluate($left)),
        );
    }

    public static function day(): int
    {
        return 21;
    }

    private static function evaluate(string $monkey): int
    {
        if (isset(self::$values[$monkey])) {
            return self::$values[$monkey];
        }

        $job = self::$jobs[$monkey];

        if (is_int($job)) {
            return self::$values[$monkey] = $job;
        }

        [$left, $operator, $right] = $job;

        $a = self::evaluate($left);
        $b = self::evaluate($right);

        return self::$values[$monkey] = match ($operator) {
            '+' => $a + $b,
            '-' => $a - $b,
            '*' => $a * $b,
            default => intdiv($a, $b),
        };
    }

    private static function dependsOnHuman(string $monkey): bool
    {
        if ($monkey === 'humn') {
            return true;
        }

        $job = self::$jobs[$monkey];

        return !is_int($job) && (self::dependsOnHuman($job[0]) || self::dependsOnHuman($job[2]));
    }

    private static function solve(string $monkey, int $target): int
    {
        if ($monkey === 'humn') {
            return $target;
        }

        [$left, $operator, $right] = self::$jobs[$monkey];

        if (self::dependsOnHuman($left)) {
            $known = self::evaluate($right);

            return self::solve(
                $left,
                match ($operator) {
                    '+' => $target - $known,
                    '-' => $target + $known,
                    '*' => intdiv($target, $known),
                    default => $target * $known,
                },
            );
        }

        $known = self::evaluate($left);

        return self::solve(
            $right,
            match ($operator) {
                '+' => $target - $known,
                '-' => $known - $target,
                '*' => intdiv($target, $known),
                default => intdiv($known, $target),
            },
        );
    }
}
