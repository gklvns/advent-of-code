<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PyroclasticFlow extends Task
{
    private const array ROCKS = [
        [0b0011110],
        [0b0001000, 0b0011100, 0b0001000],
        [0b0011100, 0b0000100, 0b0000100],
        [0b0010000, 0b0010000, 0b0010000, 0b0010000],
        [0b0011000, 0b0011000],
    ];

    private const int SHORT_COUNT = 2022;
    private const int LONG_COUNT  = 1000000000000;
    private const int SURFACE     = 40;

    public static function day(): int
    {
        return 17;
    }

    protected static function parse(string $file): string
    {
        return trim(File::contents($file));
    }

    protected static function partOne(string $jets): int
    {
        return self::height($jets, self::SHORT_COUNT);
    }

    protected static function partTwo(string $jets): int
    {
        return self::height($jets, self::LONG_COUNT);
    }

    private static function height(string $jets, int $count): int
    {
        $chamber = [];
        $height  = 0;
        $jet     = 0;
        $length  = strlen($jets);
        $seen    = [];
        $skipped = 0;

        for ($dropped = 0; $dropped < $count; $dropped++) {
            $rock = self::ROCKS[$dropped % 5];
            $y    = $height + 3;

            while (true) {
                $pushed = $jets[$jet] === '<'
                    ? (array_any($rock, static fn (int $row): bool => ($row & 0b1000000) !== 0)
                        ? $rock
                        : array_map(
                            static fn (int $row): int => $row << 1,
                            $rock,
                        ))
                    : (array_any($rock, static fn (int $row): bool => ($row & 1) !== 0)
                        ? $rock
                        : array_map(
                            static fn (int $row): int => $row >> 1,
                            $rock,
                        ));

                $jet = ($jet + 1) % $length;

                if (!self::collides($chamber, $pushed, $y)) {
                    $rock = $pushed;
                }

                if ($y === 0 || self::collides($chamber, $rock, $y - 1)) {
                    break;
                }

                $y--;
            }

            foreach ($rock as $offset => $row) {
                $chamber[$y + $offset] = ($chamber[$y + $offset] ?? 0) | $row;
            }

            $height = max($height, $y + count($rock));

            if ($skipped === 0 && $height >= self::SURFACE) {
                $key = ($dropped % 5) . '|' . $jet . '|' . implode(
                    ',',
                    array_slice($chamber, $height - self::SURFACE, self::SURFACE),
                );

                if (isset($seen[$key])) {
                    [$previousDropped, $previousHeight] = $seen[$key];

                    $cycle   = $dropped - $previousDropped;
                    $repeats = intdiv($count - $dropped - 1, $cycle);

                    $skipped = $repeats * ($height - $previousHeight);
                    $dropped += $repeats * $cycle;
                } else {
                    $seen[$key] = [$dropped, $height];
                }
            }
        }

        return $height + $skipped;
    }

    private static function collides(array $chamber, array $rock, int $y): bool
    {
        foreach ($rock as $offset => $row) {
            if (($chamber[$y + $offset] ?? 0) & $row) {
                return true;
            }
        }

        return false;
    }
}
