<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RucksackReorganization extends Task
{
    private const int GROUP_SIZE = 3;

    public static function run(string $file): void
    {
        $rucksacks = array_map(trim(...), File::lines($file));

        self::result(
            array_sum(
                array_map(
                    static fn (string $rucksack): int => self::priority(
                        self::common(str_split($rucksack, strlen($rucksack) / 2)),
                    ),
                    $rucksacks,
                ),
            ),
        );

        self::result(
            array_sum(
                array_map(
                    static fn (array $group): int => self::priority(self::common($group)),
                    array_chunk($rucksacks, self::GROUP_SIZE),
                ),
            ),
        );
    }

    public static function day(): int
    {
        return 3;
    }

    private static function common(array $items): string
    {
        return current(array_intersect(...array_map(str_split(...), $items)));
    }

    private static function priority(string $item): int
    {
        return ctype_lower($item) ? ord($item) - ord('a') + 1 : ord($item) - ord('A') + 27;
    }
}
