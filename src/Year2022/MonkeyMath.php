<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class MonkeyMath extends Task
{
    public static function day(): int
    {
        return 21;
    }

    protected static function parse(string $file): array
    {
        $jobs = [];

        foreach (File::lines($file) as $line) {
            [$name, $job] = explode(': ', trim($line));

            $jobs[$name] = is_numeric($job) ? (int) $job : explode(' ', $job);
        }

        return $jobs;
    }

    protected static function partOne(array $jobs): int
    {
        $values = [];

        return self::evaluate($jobs, $values, 'root');
    }

    protected static function partTwo(array $jobs): int
    {
        $values = [];

        [$left, , $right] = $jobs['root'];

        return self::dependsOnHuman($jobs, $left)
            ? self::solve($jobs, $values, $left, self::evaluate($jobs, $values, $right))
            : self::solve($jobs, $values, $right, self::evaluate($jobs, $values, $left));
    }

    private static function evaluate(array $jobs, array &$values, string $monkey): int
    {
        if (isset($values[$monkey])) {
            return $values[$monkey];
        }

        $job = $jobs[$monkey];

        if (is_int($job)) {
            return $values[$monkey] = $job;
        }

        [$left, $operator, $right] = $job;

        $a = self::evaluate($jobs, $values, $left);
        $b = self::evaluate($jobs, $values, $right);

        return $values[$monkey] = match ($operator) {
            '+' => $a + $b,
            '-' => $a - $b,
            '*' => $a * $b,
            default => intdiv($a, $b),
        };
    }

    private static function dependsOnHuman(array $jobs, string $monkey): bool
    {
        if ($monkey === 'humn') {
            return true;
        }

        $job = $jobs[$monkey];

        return !is_int($job) && (self::dependsOnHuman($jobs, $job[0]) || self::dependsOnHuman($jobs, $job[2]));
    }

    private static function solve(array $jobs, array &$values, string $monkey, int $target): int
    {
        if ($monkey === 'humn') {
            return $target;
        }

        [$left, $operator, $right] = $jobs[$monkey];

        if (self::dependsOnHuman($jobs, $left)) {
            $known = self::evaluate($jobs, $values, $right);

            return self::solve(
                $jobs,
                $values,
                $left,
                match ($operator) {
                    '+' => $target - $known,
                    '-' => $target + $known,
                    '*' => intdiv($target, $known),
                    default => $target * $known,
                },
            );
        }

        $known = self::evaluate($jobs, $values, $left);

        return self::solve(
            $jobs,
            $values,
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
