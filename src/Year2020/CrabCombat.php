<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CrabCombat extends Task
{
    public static function day(): int
    {
        return 22;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $block): array => array_map(
                intval(...),
                array_slice(preg_split('/\R/', trim($block)), 1),
            ),
            preg_split('/\R\R/', trim(File::contents($file))),
        );
    }

    protected static function partOne(array $decks): int
    {
        [$first, $second] = $decks;

        while ($first !== [] && $second !== []) {
            $a = array_shift($first);
            $b = array_shift($second);

            if ($a > $b) {
                array_push($first, $a, $b);
            } else {
                array_push($second, $b, $a);
            }
        }

        return self::score($first !== [] ? $first : $second);
    }

    protected static function partTwo(array $decks): int
    {
        [$firstWins, $first, $second] = self::recursiveCombat($decks[0], $decks[1]);

        return self::score($firstWins ? $first : $second);
    }

    private static function recursiveCombat(array $first, array $second): array
    {
        $seen = [];

        while ($first !== [] && $second !== []) {
            $state = implode(',', $first) . '|' . implode(',', $second);

            if (isset($seen[$state])) {
                return [true, $first, $second];
            }

            $seen[$state] = true;

            $a = array_shift($first);
            $b = array_shift($second);

            $firstWins = count($first) >= $a && count($second) >= $b
                ? self::recursiveCombat(array_slice($first, 0, $a), array_slice($second, 0, $b))[0]
                : $a > $b;

            if ($firstWins) {
                array_push($first, $a, $b);
            } else {
                array_push($second, $b, $a);
            }
        }

        return [$first !== [], $first, $second];
    }

    private static function score(array $deck): int
    {
        $score = 0;

        foreach (array_reverse($deck) as $position => $card) {
            $score += ($position + 1) * $card;
        }

        return $score;
    }
}
