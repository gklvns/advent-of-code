<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RestroomRedoubt extends Task
{
    private const int SECONDS = 100;

    public static function day(): int
    {
        return 14;
    }

    protected static function parse(string $file): array
    {
        preg_match_all('/-?\d+/', File::contents($file), $matches);

        $robots    = array_chunk(array_map(intval(...), $matches[0]), 4);
        $isExample = max(array_column($robots, 0)) < 11 && max(array_column($robots, 1)) < 7;

        return [$robots, $isExample ? 11 : 101, $isExample ? 7 : 103];
    }

    protected static function partOne(array $room): int
    {
        [$robots, $width, $height] = $room;

        $quadrants = [0, 0, 0, 0];
        $middleX   = intdiv($width, 2);
        $middleY   = intdiv($height, 2);

        foreach (self::positions($robots, $width, $height, self::SECONDS) as [$x, $y]) {
            if ($x !== $middleX && $y !== $middleY) {
                $quadrants[($x > $middleX ? 1 : 0) + ($y > $middleY ? 2 : 0)]++;
            }
        }

        return array_product($quadrants);
    }

    protected static function partTwo(array $room): ?int
    {
        [$robots, $width, $height] = $room;

        for ($seconds = 1, $limit = $width * $height; $seconds <= $limit; $seconds++) {
            $positions = array_map(
                static fn (array $p): int => $p[1] * $width + $p[0],
                self::positions($robots, $width, $height, $seconds),
            );

            if (count(array_unique($positions)) === count($positions)) {
                return $seconds;
            }
        }

        return null;
    }

    private static function positions(array $robots, int $width, int $height, int $seconds): array
    {
        return array_map(
            static fn (array $r): array => [
                (($r[0] + $r[2] * $seconds) % $width + $width) % $width,
                (($r[1] + $r[3] * $seconds) % $height + $height) % $height,
            ],
            $robots,
        );
    }
}
