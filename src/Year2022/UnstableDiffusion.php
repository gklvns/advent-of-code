<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class UnstableDiffusion extends Task
{
    private const int ROUNDS = 10;
    private const int STRIDE = 4096;
    private const int OFFSET = 2048;

    private const array NEIGHBOURS = [[-1, -1], [-1, 0], [-1, 1], [0, -1], [0, 1], [1, -1], [1, 0], [1, 1]];

    private const array PROPOSALS = [
        [[-1, -1], [-1, 0], [-1, 1], [-1, 0]],
        [[1, -1], [1, 0], [1, 1], [1, 0]],
        [[-1, -1], [0, -1], [1, -1], [0, -1]],
        [[-1, 1], [0, 1], [1, 1], [0, 1]],
    ];

    public static function day(): int
    {
        return 23;
    }

    protected static function parse(string $file): array
    {
        $elves = [];

        foreach (File::lines($file) as $y => $line) {
            foreach (str_split(trim($line)) as $x => $char) {
                if ($char === '#') {
                    $elves[self::key($y, $x)] = [$y, $x];
                }
            }
        }

        return $elves;
    }

    protected static function partOne(array $elves): ?int
    {
        return self::spread($elves)[0];
    }

    protected static function partTwo(array $elves): int
    {
        return self::spread($elves)[1];
    }

    private static function spread(array $elves): array
    {
        $emptyTiles = null;

        for ($round = 0; ; $round++) {
            $proposals = [];
            $counts    = [];

            foreach ($elves as $key => [$y, $x]) {
                if (!array_any(
                    self::NEIGHBOURS,
                    static fn (array $n): bool => isset($elves[self::key($y + $n[0], $x + $n[1])]),
                )) {
                    continue;
                }

                for ($i = 0; $i < 4; $i++) {
                    [$a, $b, $c, $move] = self::PROPOSALS[($round + $i) % 4];

                    if (isset($elves[self::key($y + $a[0], $x + $a[1])])
                        || isset($elves[self::key($y + $b[0], $x + $b[1])])
                        || isset($elves[self::key($y + $c[0], $x + $c[1])])) {
                        continue;
                    }

                    $target          = self::key($y + $move[0], $x + $move[1]);
                    $proposals[$key] = [$target, $y + $move[0], $x + $move[1]];
                    $counts[$target] = ($counts[$target] ?? 0) + 1;

                    break;
                }
            }

            $moved = false;

            foreach ($proposals as $key => [$target, $ny, $nx]) {
                if ($counts[$target] === 1) {
                    unset($elves[$key]);

                    $elves[$target] = [$ny, $nx];
                    $moved          = true;
                }
            }

            if ($round === self::ROUNDS - 1) {
                $ys = array_column($elves, 0);
                $xs = array_column($elves, 1);

                $emptyTiles = (max($ys) - min($ys) + 1) * (max($xs) - min($xs) + 1) - count($elves);
            }

            if (!$moved) {
                return [$emptyTiles, $round + 1];
            }
        }
    }

    private static function key(int $y, int $x): int
    {
        return ($y + self::OFFSET) * self::STRIDE + $x + self::OFFSET;
    }
}
