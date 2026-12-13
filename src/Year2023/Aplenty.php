<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Aplenty extends Task
{
    private const int MAXIMUM = 4000;

    public static function day(): int
    {
        return 19;
    }

    protected static function parse(string $file): array
    {
        [$workflowLines, $partLines] = preg_split('/\R\R/', trim(File::contents($file)));

        $workflows = [];

        foreach (preg_split('/\R/', $workflowLines) as $line) {
            preg_match('/^(\w+){(.*)}$/', trim($line), $matches);

            $workflows[$matches[1]] = array_map(
                static function (string $rule): array {
                    if (!str_contains($rule, ':')) {
                        return [null, null, null, $rule];
                    }

                    preg_match('/^(\w)([<>])(\d+):(\w+)$/', $rule, $parts);

                    return [$parts[1], $parts[2], (int) $parts[3], $parts[4]];
                },
                explode(',', $matches[2]),
            );
        }

        $parts = [];

        foreach (preg_split('/\R/', $partLines) as $line) {
            preg_match_all('/(\w)=(\d+)/', $line, $matches);

            $parts[] = array_combine($matches[1], array_map(intval(...), $matches[2]));
        }

        return [$workflows, $parts];
    }

    protected static function partOne(array $system): int
    {
        [$workflows, $parts] = $system;

        $sum = 0;

        foreach ($parts as $part) {
            if (self::isAccepted($workflows, $part)) {
                $sum += array_sum($part);
            }
        }

        return $sum;
    }

    protected static function partTwo(array $system): int
    {
        [$workflows] = $system;

        return self::countCombinations($workflows, 'in', array_fill_keys(['x', 'm', 'a', 's'], [1, self::MAXIMUM]));
    }

    private static function isAccepted(array $workflows, array $part): bool
    {
        $workflow = 'in';

        while ($workflow !== 'A' && $workflow !== 'R') {
            foreach ($workflows[$workflow] as [$category, $operator, $value, $target]) {
                if ($category === null || ($operator === '<' ? $part[$category] < $value : $part[$category] > $value)) {
                    $workflow = $target;

                    break;
                }
            }
        }

        return $workflow === 'A';
    }

    private static function countCombinations(array $workflows, string $workflow, array $ranges): int
    {
        if ($workflow === 'R') {
            return 0;
        }

        if ($workflow === 'A') {
            return array_product(array_map(static fn (array $range): int => $range[1] - $range[0] + 1, $ranges));
        }

        $total = 0;

        foreach ($workflows[$workflow] as [$category, $operator, $value, $target]) {
            if ($category === null) {
                return $total + self::countCombinations($workflows, $target, $ranges);
            }

            [$low, $high] = $ranges[$category];

            [$matching, $remaining] = $operator === '<'
                ? [[$low, min($high, $value - 1)], [max($low, $value), $high]]
                : [[max($low, $value + 1), $high], [$low, min($high, $value)]];

            if ($matching[0] <= $matching[1]) {
                $total += self::countCombinations($workflows, $target, [...$ranges, $category => $matching]);
            }

            if ($remaining[0] > $remaining[1]) {
                return $total;
            }

            $ranges[$category] = $remaining;
        }

        return $total;
    }
}
