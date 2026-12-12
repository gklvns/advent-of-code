<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2025;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PrintingDepartment extends Task
{
    private const string ROLL_OF_PAPER = '@';
    private const int    MIN_ADJACENT  = 4;
    private const array  ADJACENT      = [[0, -1], [1, -1], [1, 0], [1, 1], [0, 1], [-1, 1], [-1, 0], [-1, -1]];

    private static array $adjacent = [];

    private static array $accessible = [];

    public static function run(string $file): void
    {
        self::countAdjacentPaperRolls(array_map(str_split(...), File::lines($file)));

        self::$accessible = array_keys(
            array_filter(self::$adjacent, static fn (int $count) => $count < self::MIN_ADJACENT),
        );

        self::countAccessiblePaperRolls();
        self::countRemovedAccessiblePaperRolls();
    }

    public static function day(): int
    {
        return 4;
    }

    private static function countAccessiblePaperRolls(): void
    {
        self::result(count(self::$accessible));
    }

    private static function countRemovedAccessiblePaperRolls(): void
    {
        $adjacent = self::$adjacent;
        $queue    = self::$accessible;
        $queued   = array_fill_keys($queue, true);
        $count    = 0;

        while ($queue !== []) {
            $roll = array_pop($queue);

            $count++;

            [$x, $y] = explode(',', (string) $roll) |> (static fn (array $position) => array_map(
                intval(...),
                $position,
            ));

            foreach (self::ADJACENT as [$xx, $yy]) {
                $neighbour = ($x + $xx) . ',' . ($y + $yy);

                if (!isset($adjacent[$neighbour]) || isset($queued[$neighbour])) {
                    continue;
                }

                if (--$adjacent[$neighbour] < self::MIN_ADJACENT) {
                    $queued[$neighbour] = true;
                    $queue[]            = $neighbour;
                }
            }
        }

        self::result($count);
    }

    private static function countAdjacentPaperRolls(array $grid): void
    {
        self::$adjacent = [];

        foreach ($grid as $y => $cells) {
            foreach ($cells as $x => $cell) {
                if ($cell !== self::ROLL_OF_PAPER) {
                    continue;
                }

                $adjacent = 0;

                foreach (self::ADJACENT as [$xx, $yy]) {
                    if (($grid[$y + $yy][$x + $xx] ?? null) === self::ROLL_OF_PAPER) {
                        $adjacent++;
                    }
                }

                self::$adjacent["$x,$y"] = $adjacent;
            }
        }
    }
}
