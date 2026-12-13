<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class GiantSquid extends Task
{
    public static function day(): int
    {
        return 4;
    }

    protected static function parse(string $file): array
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

        return [$draws, $boards];
    }

    protected static function partOne(array $game): int
    {
        return self::play($game)[0];
    }

    protected static function partTwo(array $game): int
    {
        $scores = self::play($game);

        return end($scores);
    }

    private static function play(array $game): array
    {
        [$draws, $boards] = $game;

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

        return $scores;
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
