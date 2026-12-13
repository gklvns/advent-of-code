<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LanParty extends Task
{
    public static function day(): int
    {
        return 23;
    }

    protected static function parse(string $file): array
    {
        $links = [];

        foreach (File::lines($file) as $line) {
            [$a, $b] = explode('-', trim($line));

            $links[$a][$b] = true;
            $links[$b][$a] = true;
        }

        return $links;
    }

    protected static function partOne(array $links): int
    {
        $count = 0;

        foreach ($links as $a => $neighbours) {
            foreach (array_keys($neighbours) as $b) {
                if ($b <= $a) {
                    continue;
                }

                foreach (array_keys($neighbours) as $c) {
                    if ($c > $b && isset($links[$b][$c]) && ($a[0] === 't' || $b[0] === 't' || $c[0] === 't')) {
                        $count++;
                    }
                }
            }
        }

        return $count;
    }

    protected static function partTwo(array $links): string
    {
        $largest = self::largestParty($links, [], array_keys($links), []);

        sort($largest);

        return implode(',', $largest);
    }

    private static function largestParty(array $links, array $party, array $candidates, array $excluded): array
    {
        if ($candidates === []) {
            return $excluded === [] ? $party : [];
        }

        $largest = [];

        foreach ($candidates as $computer) {
            $neighbours = $links[$computer];

            $found = self::largestParty(
                $links,
                [...$party, $computer],
                array_values(array_filter($candidates, static fn (string $other): bool => isset($neighbours[$other]))),
                array_values(array_filter($excluded, static fn (string $other): bool => isset($neighbours[$other]))),
            );

            if (count($found) > count($largest)) {
                $largest = $found;
            }

            $candidates = array_values(array_diff($candidates, [$computer]));
            $excluded[] = $computer;
        }

        return $largest;
    }
}
