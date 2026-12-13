<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GiantSquid extends Task
{
    public static function run(string $file): void
    {
        $blocks = preg_split('/\R\R/', trim(File::contents($file)));
        $draws  = array_map(intval(...), explode(',', array_shift($blocks)));

        $boards = array_map(
            static fn (string $block): array => array_map(
                static fn (string $row): array => array_map(intval(...), preg_split('/\s+/', trim($row))),
                preg_split('/\R/', trim($block)),
            ),
            $blocks,
        );

        $marked = array_fill(0, count($boards), []);
        $won    = [];
        $scores = [];

        foreach ($draws as $draw) {
            foreach ($boards as $index => $board) {
                if (isset($won[$index])) {
                    continue;
                }

                $marked[$index][$draw] = true;

                if (self::hasWon($board, $marked[$index])) {
                    $won[$index] = true;
                    $scores[]    = $draw * array_sum(
                            array_filter(
                                array_merge(...$board),
                                static fn (int $number): bool => !isset($marked[$index][$number]),
                            ),
                        );
                }
            }
        }

        self::result($scores[0]);
        self::result(end($scores));
    }

    public static function day(): int
    {
        return 4;
    }

    private static function hasWon(array $board, array $marked): bool
    {
        $lines = [...$board, ...array_map(null, ...$board)];

        return array_any(
            $lines,
            static fn (array $line): bool => array_all($line, static fn (int $number): bool => isset($marked[$number])),
        );
    }
}
