<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class HistorianHysteria extends Task
{
    private static array $left  = [];
    private static array $right = [];

    public static function run(string $file): void
    {
        self::$left  = [];
        self::$right = [];

        foreach (File::lines($file) as $line) {
            [$left, $right] = array_map(intval(...), preg_split('/\s+/', trim($line)));

            self::$left[]  = $left;
            self::$right[] = $right;
        }

        self::sumDistances();
        self::sumSimilarityScores();
    }

    public static function day(): int
    {
        return 1;
    }

    private static function sumDistances(): void
    {
        $left  = self::$left;
        $right = self::$right;

        sort($left);
        sort($right);

        self::result(array_sum(array_map(static fn (int $a, int $b): int => abs($a - $b), $left, $right)));
    }

    private static function sumSimilarityScores(): void
    {
        $counts = array_count_values(self::$right);

        self::result(array_sum(array_map(static fn (int $id): int => $id * ($counts[$id] ?? 0), self::$left)));
    }
}
