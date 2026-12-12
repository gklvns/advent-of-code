<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class DustyShed extends Task
{
    private const int TOP = 3;

    private static array $ids = [];

    public static function run(string $file): void
    {
        $counts = array_count_values(array_map(intval(...), File::lines($file)));

        asort($counts);

        self::$ids = array_keys($counts);

        self::multiplyMostCommonIds();
        self::multiplyLeastCommonIds();
    }

    public static function day(): int
    {
        return 1;
    }

    private static function multiplyMostCommonIds(): void
    {
        self::result(array_product(array_slice(self::$ids, -self::TOP)));
    }

    private static function multiplyLeastCommonIds(): void
    {
        self::result(array_product(array_slice(self::$ids, 0, self::TOP)));
    }
}
