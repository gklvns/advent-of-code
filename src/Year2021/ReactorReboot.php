<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ReactorReboot extends Task
{
    private const int LIMIT = 50;

    public static function day(): int
    {
        return 22;
    }

    protected static function parse(string $file): array
    {
        $steps = [];

        foreach (File::lines($file) as $line) {
            preg_match_all('/-?\d+/', $line, $matches);

            $steps[] = [str_starts_with($line, 'on'), array_map(intval(...), $matches[0])];
        }

        return $steps;
    }

    protected static function partOne(array $steps): int
    {
        $region = [-self::LIMIT, self::LIMIT, -self::LIMIT, self::LIMIT, -self::LIMIT, self::LIMIT];
        $inside = [];

        foreach ($steps as [$on, $cuboid]) {
            $overlap = self::intersect($cuboid, $region);

            if ($overlap !== null) {
                $inside[] = [$on, $overlap];
            }
        }

        return self::countOn($inside);
    }

    protected static function partTwo(array $steps): int
    {
        return self::countOn($steps);
    }

    private static function countOn(array $steps): int
    {
        $signed = [];

        foreach ($steps as [$on, $cuboid]) {
            $additions = [];

            foreach ($signed as [$existing, $sign]) {
                $overlap = self::intersect($existing, $cuboid);

                if ($overlap !== null) {
                    $additions[] = [$overlap, -$sign];
                }
            }

            if ($on) {
                $additions[] = [$cuboid, 1];
            }

            $signed = [...$signed, ...$additions];
        }

        return array_sum(array_map(
            static fn (array $entry): int => $entry[1] * ($entry[0][1] - $entry[0][0] + 1) * ($entry[0][3] - $entry[0][2] + 1) * ($entry[0][5] - $entry[0][4] + 1),
            $signed,
        ));
    }

    private static function intersect(array $a, array $b): ?array
    {
        $result = [];

        for ($axis = 0; $axis < 6; $axis += 2) {
            $from = max($a[$axis], $b[$axis]);
            $to   = min($a[$axis + 1], $b[$axis + 1]);

            if ($from > $to) {
                return null;
            }

            array_push($result, $from, $to);
        }

        return $result;
    }
}
