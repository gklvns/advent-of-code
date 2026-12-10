<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class IcyExpanse extends Task
{
    private const int INFINITY = PHP_INT_MAX >> 1;

    /**
     * @var int[][]
     */
    private const array DIRECTIONS = [[-1, 0], [1, 0], [0, -1], [0, 1]];

    public static function run(string $file): void
    {
        $individual = 1;
        $broadcast  = 1;

        foreach (preg_split('/\R\s*\R/', trim(File::contents($file))) as $region) {
            $map = preg_split('/\R/', trim($region));

            $individual *= self::fewestInstructions($map);
            $broadcast  *= self::fewestBroadcasts($map);
        }

        self::result($individual);
        self::result($broadcast);
    }

    public static function day(): int
    {
        return 10;
    }

    /**
     * @param string[] $map
     */
    private static function fewestInstructions(array $map): int
    {
        $robots   = [];
        $shelters = [];

        foreach ($map as $y => $row) {
            foreach (str_split($row) as $x => $tile) {
                if ($tile === '@') {
                    $robots[] = [$y, $x];
                } elseif ($tile === 'S') {
                    $shelters[] = [$y, $x];
                }
            }
        }

        $costs = [];

        foreach ($robots as $robot) {
            $distances = self::distances($map, $robot);
            $costs[]   = array_map(
                static fn (array $shelter): int => $distances[$shelter[0]][$shelter[1]] ?? self::INFINITY,
                $shelters,
            );
        }

        return self::assign($costs, count($shelters));
    }

    /**
     * @param string[] $map
     */
    private static function fewestBroadcasts(array $map): int
    {
        $width    = strlen($map[0]);
        $start    = [];
        $shelters = [];
        $walls    = [];

        foreach ($map as $y => $row) {
            foreach (str_split($row) as $x => $tile) {
                $walls[$y * $width + $x] = $tile === '#';

                if ($tile === '@') {
                    $start[] = $y * $width + $x;
                } elseif ($tile === 'S') {
                    $shelters[$y * $width + $x] = true;
                }
            }
        }

        sort($start);

        $near  = array_fill_keys(array_keys($shelters), 0);
        $queue = array_keys($shelters);

        for ($i = 0; $i < count($queue); $i++) {
            foreach ([-$width, $width, -1, 1] as $delta) {
                $next = $queue[$i] + $delta;

                if (!$walls[$next] && !isset($near[$next])) {
                    $near[$next] = $near[$queue[$i]] + 1;
                    $queue[]     = $next;
                }
            }
        }

        $estimate = static fn (array $state): int => max(
            array_map(static fn (int $p): int => $near[$p] ?? self::INFINITY, $state),
        );
        $key      = static fn (array $state): string => pack('v*', ...$state);

        $best    = [$key($start) => 0];
        $buckets = [$estimate($start) => [[$start, 0]]];

        while ($buckets !== []) {
            $f = min(array_keys($buckets));

            while ($buckets[$f] !== []) {
                [$state, $g] = array_pop($buckets[$f]);

                if ($best[$key($state)] < $g) {
                    continue;
                }

                if (count(array_intersect_key(array_flip($state), $shelters)) === count($state)) {
                    return $g;
                }

                foreach ([-$width, $width, -1, 1] as $delta) {
                    $moved = self::move($state, $delta, $walls);

                    sort($moved);

                    $movedKey = $key($moved);

                    if (($best[$movedKey] ?? self::INFINITY) <= $g + 1) {
                        continue;
                    }

                    $best[$movedKey]                       = $g + 1;
                    $buckets[$g + 1 + $estimate($moved)][] = [$moved, $g + 1];
                }
            }

            unset($buckets[$f]);
        }

        return self::INFINITY;
    }

    /**
     * @param int[]  $state
     * @param bool[] $walls
     *
     * @return int[]
     */
    private static function move(array $state, int $delta, array $walls): array
    {
        $order = $state;

        $delta > 0 ? rsort($order) : sort($order);

        $occupied = array_flip($state);

        foreach ($order as $position) {
            $target = $position + $delta;

            if ($walls[$target] || isset($occupied[$target])) {
                continue;
            }

            unset($occupied[$position]);

            $occupied[$target] = true;
        }

        return array_keys($occupied);
    }

    /**
     * @param string[] $map
     * @param int[]    $start
     *
     * @return int[][]
     */
    private static function distances(array $map, array $start): array
    {
        $distances = [$start[0] => [$start[1] => 0]];
        $queue     = [$start];

        for ($i = 0; $i < count($queue); $i++) {
            [$y, $x] = $queue[$i];

            foreach (self::DIRECTIONS as [$dy, $dx]) {
                $ny = $y + $dy;
                $nx = $x + $dx;

                if (!isset($map[$ny][$nx]) || $map[$ny][$nx] === '#' || isset($distances[$ny][$nx])) {
                    continue;
                }

                $distances[$ny][$nx] = $distances[$y][$x] + 1;
                $queue[]             = [$ny, $nx];
            }
        }

        return $distances;
    }

    /**
     * @param int[][] $costs
     */
    private static function assign(array $costs, int $shelters): int
    {
        $best = [0 => 0];

        foreach ($costs as $row) {
            $next = [];

            foreach ($best as $used => $cost) {
                for ($s = 0; $s < $shelters; $s++) {
                    if (($used >> $s) & 1 || $row[$s] >= self::INFINITY) {
                        continue;
                    }

                    $mask        = $used | (1 << $s);
                    $total       = $cost + $row[$s];
                    $next[$mask] = min($next[$mask] ?? self::INFINITY, $total);
                }
            }

            $best = $next;
        }

        return min($best);
    }
}
