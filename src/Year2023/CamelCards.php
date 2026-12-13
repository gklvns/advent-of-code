<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class CamelCards extends Task
{
    private const string CARDS        = '23456789TJQKA';
    private const string JOKER_CARDS  = 'J23456789TQKA';
    private const string RANK_SYMBOLS = 'abcdefghijklm';

    private static array $hands = [];

    public static function run(string $file): void
    {
        self::$hands = array_map(
            static fn (string $line): array => explode(' ', trim($line)),
            File::lines($file),
        );

        self::sumWinnings(false);
        self::sumWinnings(true);
    }

    public static function day(): int
    {
        return 7;
    }

    private static function sumWinnings(bool $jokers): void
    {
        $order = $jokers ? self::JOKER_CARDS : self::CARDS;
        $keys  = [];

        foreach (self::$hands as [$hand, $bid]) {
            $keys[] = [self::type($hand, $jokers) . strtr($hand, $order, self::RANK_SYMBOLS), (int) $bid];
        }

        usort($keys, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $sum = 0;

        foreach ($keys as $rank => [, $bid]) {
            $sum += ($rank + 1) * $bid;
        }

        self::result($sum);
    }

    private static function type(string $hand, bool $jokers): string
    {
        $jokerCount = $jokers ? substr_count($hand, 'J') : 0;
        $counts     = count_chars($jokers ? str_replace('J', '', $hand) : $hand, 1);

        rsort($counts);

        $counts[0] = ($counts[0] ?? 0) + $jokerCount;

        return implode('', $counts) . '|';
    }
}
