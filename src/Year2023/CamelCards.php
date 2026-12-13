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

    public static function day(): int
    {
        return 7;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static fn (string $line): array => explode(' ', trim($line)),
            File::lines($file),
        );
    }

    protected static function partOne(array $hands): int
    {
        return self::sumWinnings($hands, false);
    }

    protected static function partTwo(array $hands): int
    {
        return self::sumWinnings($hands, true);
    }

    private static function sumWinnings(array $hands, bool $jokers): int
    {
        $order = $jokers ? self::JOKER_CARDS : self::CARDS;
        $keys  = [];

        foreach ($hands as [$hand, $bid]) {
            $keys[] = [self::type($hand, $jokers) . strtr($hand, $order, self::RANK_SYMBOLS), (int) $bid];
        }

        usort($keys, static fn (array $a, array $b): int => $a[0] <=> $b[0]);

        $sum = 0;

        foreach ($keys as $rank => [, $bid]) {
            $sum += ($rank + 1) * $bid;
        }

        return $sum;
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
