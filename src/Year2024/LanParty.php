<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LanParty extends Task
{
    private static array $links   = [];
    private static array $largest = [];

    public static function run(string $file): void
    {
        self::$links   = [];
        self::$largest = [];

        foreach (File::lines($file) as $line) {
            [$a, $b] = explode('-', trim($line));

            self::$links[$a][$b] = true;
            self::$links[$b][$a] = true;
        }

        self::countHistorianTriples();
        self::findLargestParty();
    }

    public static function day(): int
    {
        return 23;
    }

    private static function countHistorianTriples(): void
    {
        $count = 0;

        foreach (self::$links as $a => $neighbours) {
            foreach (array_keys($neighbours) as $b) {
                if ($b <= $a) {
                    continue;
                }

                foreach (array_keys($neighbours) as $c) {
                    if ($c > $b && isset(self::$links[$b][$c]) && ($a[0] === 't' || $b[0] === 't' || $c[0] === 't')) {
                        $count++;
                    }
                }
            }
        }

        self::result($count);
    }

    private static function findLargestParty(): void
    {
        self::expand([], array_keys(self::$links), []);

        sort(self::$largest);

        self::result(implode(',', self::$largest));
    }

    private static function expand(array $party, array $candidates, array $excluded): void
    {
        if ($candidates === [] && $excluded === []) {
            if (count($party) > count(self::$largest)) {
                self::$largest = $party;
            }

            return;
        }

        foreach ($candidates as $computer) {
            $neighbours = self::$links[$computer];

            self::expand(
                [...$party, $computer],
                array_values(array_filter($candidates, static fn (string $other): bool => isset($neighbours[$other]))),
                array_values(array_filter($excluded, static fn (string $other): bool => isset($neighbours[$other]))),
            );

            $candidates = array_values(array_diff($candidates, [$computer]));
            $excluded[] = $computer;
        }
    }
}
