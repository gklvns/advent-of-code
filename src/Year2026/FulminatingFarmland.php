<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use InvalidArgumentException;

final class FulminatingFarmland extends Task
{
    private const string WAYPOINTS = 'roygbv';

    private static array $program = [];

    private static array $counts = [];

    public static function run(string $file): void
    {
        self::$program = array_map(
            self::index(...),
            str_split(trim(File::contents($file))),
        );

        self::$counts = array_replace(
            array_fill(0, strlen(self::WAYPOINTS), 0),
            array_count_values(self::$program),
        );

        self::countTravelledDistance();
        self::countRearrangedTravelledDistance();
    }

    public static function day(): int
    {
        return 2;
    }

    private static function countTravelledDistance(): void
    {
        $position = 0;
        $distance = 0;

        foreach (self::$program as $target) {
            $distance += self::distance($position, $target);
            $position = $target;
        }

        self::result($distance);
    }

    private static function countRearrangedTravelledDistance(): void
    {
        $length   = strlen(self::WAYPOINTS);
        $counts   = self::$counts;
        $position = 0;
        $distance = 0;

        for ($left = array_sum($counts); $left > 0; $left--) {
            for ($offset = 0; $offset < $length; $offset++) {
                $target = ($position - $offset + $length) % $length;

                if ($counts[$target] > 0) {
                    $counts[$target]--;
                    $distance += self::distance($position, $target);
                    $position = $target;
                    break;
                }
            }
        }

        self::result($distance);
    }

    private static function index(string $color): int
    {
        $index = strpos(self::WAYPOINTS, $color);

        if ($index === false) {
            throw new InvalidArgumentException(sprintf('Unknown waypoint color "%s".', $color));
        }

        return $index;
    }

    private static function distance(int $from, int $to): int
    {
        $length = strlen(self::WAYPOINTS);

        return ($to - $from + $length - 1) % $length + 1;
    }
}
