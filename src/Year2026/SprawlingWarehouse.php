<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SprawlingWarehouse extends Task
{
    private const int ITEM = 2026;

    private const int BOUND = PHP_INT_MAX >> 2;

    public static function run(string $file): void
    {
        $program = array_map(self::parse(...), File::lines($file));

        self::result(self::forward($program, self::ITEM));
        self::result(self::countLocations($program, self::ITEM));
    }

    public static function day(): int
    {
        return 11;
    }

    /**
     * @return array{bool, int, string|null, int}
     */
    private static function parse(string $line): array
    {
        preg_match('/^acc = (?:acc \+ (-?\d+)|(-?\d+) - acc)(?: if acc ([<>]) (-?\d+))?$/', $line, $m);

        $isAdd = $m[1] !== '';

        return [$isAdd, (int) ($isAdd ? $m[1] : $m[2]), $m[3] ?? null, (int) ($m[4] ?? 0)];
    }

    /**
     * @param array<array{bool, int, string|null, int}> $program
     */
    private static function forward(array $program, int $acc): int
    {
        foreach ($program as [$isAdd, $x, $op, $y]) {
            if (($op === '<' && $acc >= $y) || ($op === '>' && $acc <= $y)) {
                continue;
            }

            $acc = $isAdd ? $acc + $x : $x - $acc;
        }

        return $acc;
    }

    /**
     * @param array<array{bool, int, string|null, int}> $program
     */
    private static function countLocations(array $program, int $item): int
    {
        $set = [[$item, $item]];

        foreach (array_reverse($program) as [$isAdd, $x, $op, $y]) {
            [$low, $high] = match ($op) {
                '<' => [-self::BOUND, $y - 1],
                '>' => [$y + 1, self::BOUND],
                default => [-self::BOUND, self::BOUND],
            };

            $image = array_map(
                static fn (array $i): array => $isAdd ? [$i[0] - $x, $i[1] - $x] : [$x - $i[1], $x - $i[0]],
                $set,
            );

            $next = self::clip($image, $low, $high);

            if ($op !== null) {
                $next = [
                    ...$next,
                    ...($op === '<'
                        ? self::clip($set, $high + 1, self::BOUND)
                        : self::clip(
                            $set,
                            -self::BOUND,
                            $low - 1,
                        )),
                ];
            }

            $set = self::merge($next);
        }

        return array_sum(array_map(static fn (array $i): int => $i[1] - $i[0] + 1, $set));
    }

    /**
     * @param int[][] $set
     *
     * @return int[][]
     */
    private static function clip(array $set, int $low, int $high): array
    {
        $result = [];

        foreach ($set as [$a, $b]) {
            $a = max($a, $low);
            $b = min($b, $high);

            if ($a <= $b) {
                $result[] = [$a, $b];
            }
        }

        return $result;
    }

    /**
     * @param int[][] $set
     *
     * @return int[][]
     */
    private static function merge(array $set): array
    {
        sort($set);

        $merged = [];

        foreach ($set as [$a, $b]) {
            $last = count($merged) - 1;

            if ($last >= 0 && $a <= $merged[$last][1] + 1) {
                $merged[$last][1] = max($merged[$last][1], $b);
            } else {
                $merged[] = [$a, $b];
            }
        }

        return $merged;
    }
}
