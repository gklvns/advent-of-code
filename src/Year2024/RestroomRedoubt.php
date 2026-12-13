<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RestroomRedoubt extends Task
{
    private const int SECONDS = 100;

    private static array $robots = [];
    private static int   $width  = 0;
    private static int   $height = 0;

    public static function run(string $file): void
    {
        preg_match_all('/-?\d+/', File::contents($file), $matches);

        self::$robots = array_chunk(array_map(intval(...), $matches[0]), 4);

        $isExample    = max(array_column(self::$robots, 0)) < 11 && max(array_column(self::$robots, 1)) < 7;
        self::$width  = $isExample ? 11 : 101;
        self::$height = $isExample ? 7 : 103;

        self::multiplyQuadrants();
        self::findTree();
    }

    public static function day(): int
    {
        return 14;
    }

    private static function multiplyQuadrants(): void
    {
        $quadrants = [0, 0, 0, 0];
        $middleX   = intdiv(self::$width, 2);
        $middleY   = intdiv(self::$height, 2);

        foreach (self::positions(self::SECONDS) as [$x, $y]) {
            if ($x !== $middleX && $y !== $middleY) {
                $quadrants[($x > $middleX ? 1 : 0) + ($y > $middleY ? 2 : 0)]++;
            }
        }

        self::result(array_product($quadrants));
    }

    private static function findTree(): void
    {
        for ($seconds = 1, $limit = self::$width * self::$height; $seconds <= $limit; $seconds++) {
            $positions = array_map(static fn (array $p): int => $p[1] * self::$width + $p[0],
                self::positions($seconds),
            );

            if (count(array_unique($positions)) === count($positions)) {
                self::result($seconds);

                return;
            }
        }
    }

    private static function positions(int $seconds): array
    {
        return array_map(
            static fn (array $r): array => [
                (($r[0] + $r[2] * $seconds) % self::$width + self::$width) % self::$width,
                (($r[1] + $r[3] * $seconds) % self::$height + self::$height) % self::$height,
            ],
            self::$robots,
        );
    }
}
