<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CrabCups extends Task
{
    private const int SHORT_MOVES = 100;
    private const int LONG_MOVES  = 10000000;
    private const int LONG_CUPS   = 1000000;

    public static function day(): int
    {
        return 23;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), str_split(trim(File::contents($file))));
    }

    protected static function partOne(array $cups): string
    {
        $next   = self::play($cups, count($cups), self::SHORT_MOVES);
        $labels = '';

        for ($cup = $next[1]; $cup !== 1; $cup = $next[$cup]) {
            $labels .= $cup;
        }

        return $labels;
    }

    protected static function partTwo(array $cups): int
    {
        $next = self::play($cups, self::LONG_CUPS, self::LONG_MOVES);

        return $next[1] * $next[$next[1]];
    }

    private static function play(array $cups, int $total, int $moves): array
    {
        $order = array_merge($cups, $total > count($cups) ? range(count($cups) + 1, $total) : []);
        $next  = array_fill(0, $total + 1, 0);

        foreach ($order as $index => $cup) {
            $next[$cup] = $order[($index + 1) % $total];
        }

        $current = $order[0];

        for ($move = 0; $move < $moves; $move++) {
            $first  = $next[$current];
            $second = $next[$first];
            $third  = $next[$second];

            $destination = $current === 1 ? $total : $current - 1;

            while ($destination === $first || $destination === $second || $destination === $third) {
                $destination = $destination === 1 ? $total : $destination - 1;
            }

            $next[$current]     = $next[$third];
            $next[$third]       = $next[$destination];
            $next[$destination] = $first;

            $current = $next[$current];
        }

        return $next;
    }
}
