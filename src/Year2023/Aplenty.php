<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class Aplenty extends Task
{
    private const int MAXIMUM = 4000;

    private static array $workflows = [];

    public static function run(string $file): void
    {
        [$workflows, $parts] = preg_split('/\R\R/', trim(File::contents($file)));

        self::$workflows = [];

        foreach (preg_split('/\R/', $workflows) as $line) {
            preg_match('/^(\w+){(.*)}$/', trim($line), $matches);

            self::$workflows[$matches[1]] = array_map(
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

        $sum = 0;

        foreach (preg_split('/\R/', $parts) as $line) {
            preg_match_all('/(\w)=(\d+)/', $line, $matches);

            $part = array_combine($matches[1], array_map(intval(...), $matches[2]));

            if (self::isAccepted($part)) {
                $sum += array_sum($part);
            }
        }

        self::result($sum);

        $ranges = array_fill_keys(['x', 'm', 'a', 's'], [1, self::MAXIMUM]);

        self::result(self::countCombinations('in', $ranges));
    }

    public static function day(): int
    {
        return 19;
    }

    private static function isAccepted(array $part): bool
    {
        $workflow = 'in';

        while ($workflow !== 'A' && $workflow !== 'R') {
            foreach (self::$workflows[$workflow] as [$category, $operator, $value, $target]) {
                if ($category === null || ($operator === '<' ? $part[$category] < $value : $part[$category] > $value)) {
                    $workflow = $target;

                    break;
                }
            }
        }

        return $workflow === 'A';
    }

    private static function countCombinations(string $workflow, array $ranges): int
    {
        if ($workflow === 'R') {
            return 0;
        }

        if ($workflow === 'A') {
            return array_product(array_map(static fn (array $range): int => $range[1] - $range[0] + 1, $ranges));
        }

        $total = 0;

        foreach (self::$workflows[$workflow] as [$category, $operator, $value, $target]) {
            if ($category === null) {
                return $total + self::countCombinations($target, $ranges);
            }

            [$low, $high] = $ranges[$category];

            [$matching, $remaining] = $operator === '<'
                ? [[$low, min($high, $value - 1)], [max($low, $value), $high]]
                : [[max($low, $value + 1), $high], [$low, min($high, $value)]];

            if ($matching[0] <= $matching[1]) {
                $total += self::countCombinations($target, [...$ranges, $category => $matching]);
            }

            if ($remaining[0] > $remaining[1]) {
                return $total;
            }

            $ranges[$category] = $remaining;
        }

        return $total;
    }
}
