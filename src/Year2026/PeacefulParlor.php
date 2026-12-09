<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PeacefulParlor extends Task
{
    private const int UP = 0;

    private const int DOWN = 1;

    private const int LEFT = 2;

    private const int RIGHT = 3;

    private const int COLUMN_FACTOR = 1000;

    private const int ANY = 0b111111;

    private const int PORTS = 1 << 20;

    /**
     * @var array<string, array{int[], int, int}>
     */
    private const array SHAPES = [
        '|' => [[self::UP, self::DOWN], 2, 0],
        '-' => [[self::LEFT, self::RIGHT], 3, 1],
        'F' => [[self::DOWN, self::RIGHT], 5, 2],
        '7' => [[self::DOWN, self::LEFT], 7, 3],
        'L' => [[self::UP, self::RIGHT], 11, 4],
        'J' => [[self::UP, self::LEFT], 13, 5],
    ];

    /**
     * @var int[]
     */
    private static array $connects = [];

    /**
     * @var int[]
     */
    private static array $steps = [];

    /**
     * @var int[]
     */
    private static array $times = [];

    /**
     * @var int[][]
     */
    private static array $exits = [];

    /**
     * @var int[][]
     */
    private static array $turns = [];

    /**
     * @var int[]
     */
    private static array $counts = [];

    private static int $width = 0;

    /**
     * @var int[]
     */
    private static array $cells = [];

    public static function run(string $file): void
    {
        self::prepare(File::lines($file));

        $cells = self::$cells;

        self::propagate($cells, array_keys(array_filter($cells, self::isAmbiguous(...))));

        self::result(self::sumPrintTimes($cells));

        self::result(self::sumPrintTimes(self::repair($cells)));
    }

    public static function day(): int
    {
        return 9;
    }

    /**
     * @param string[] $lines
     */
    private static function prepare(array $lines): void
    {
        self::$width    = strlen($lines[0]) + 2;
        self::$steps    = [self::UP => -self::$width, self::DOWN => self::$width, self::LEFT => -1, self::RIGHT => 1];
        self::$connects = array_fill(0, 4, 0);
        self::$times    = [];
        self::$exits    = [];
        self::$turns    = [];
        self::$counts   = array_map(static fn (int $mask): int => substr_count(decbin($mask), '1'), range(0, self::ANY));
        self::$cells    = array_fill(0, (count($lines) + 2) * self::$width, 0);

        foreach (self::SHAPES as [$directions, $time, $bit]) {
            self::$times[1 << $bit] = $time;
            self::$exits[1 << $bit] = $directions;
            self::$turns[1 << $bit] = [$directions[0] => $directions[1], $directions[1] => $directions[0]];

            foreach ($directions as $direction) {
                self::$connects[$direction] |= 1 << $bit;
            }
        }

        foreach ($lines as $row => $line) {
            foreach (str_split($line) as $column => $tile) {
                self::$cells[($row + 1) * self::$width + $column + 1] = match ($tile) {
                    '#'     => 0,
                    '.'     => self::ANY,
                    default => 1 << self::SHAPES[$tile][2],
                };
            }
        }
    }

    /**
     * @param int[] $cells
     * @param int[] $queue
     */
    private static function propagate(array &$cells, array $queue): bool
    {
        $queued = array_fill_keys($queue, true);

        while ($queue !== []) {
            $index = array_pop($queue);

            unset($queued[$index]);

            $allowed = self::ANY;

            foreach (self::$steps as $direction => $step) {
                $other    = $cells[$index + $step];
                $connects = self::$connects[$direction];
                $towards  = self::$connects[$direction ^ 1];

                if ($other === 0 || ($other & $towards) === 0) {
                    $allowed &= self::ANY & ~$connects;
                } elseif (($other & (self::ANY & ~$towards)) === 0) {
                    $allowed &= $connects;
                }
            }

            $kept = $cells[$index] & $allowed;

            if ($kept === 0) {
                return false;
            }

            if ($kept === $cells[$index]) {
                continue;
            }

            $cells[$index] = $kept;

            foreach (self::$steps as $step) {
                $neighbour = $index + $step;

                if (self::isAmbiguous($cells[$neighbour]) && !isset($queued[$neighbour])) {
                    $queue[]            = $neighbour;
                    $queued[$neighbour] = true;
                }
            }
        }

        return true;
    }

    /**
     * @param int[] $cells
     *
     * @return int[]
     */
    private static function repair(array $cells): array
    {
        $regions = self::regions($cells);
        $links   = self::links($cells, $regions);
        $options = [];

        foreach ($regions as $number => $region) {
            $options[$number] = [];

            foreach (self::fill(self::surroundings($cells, $region), $region, array_flip($region)) as $pairing) {
                $options[$number][$pairing['key']] ??= $pairing;
            }

            $options[$number] = array_values($options[$number]);
        }

        $parents = [];

        foreach ($links as $port => $other) {
            $parents[$port] = $port;
        }

        foreach ($links as $port => $other) {
            self::union($parents, $port, $other);
        }

        $chosen = self::choose($options, 0, $parents, count($regions));

        foreach ($chosen ?? [] as $assignment) {
            foreach ($assignment as $index => $shape) {
                $cells[$index] = $shape;
            }
        }

        return $cells;
    }

    /**
     * @param int[] $cells
     *
     * @return int[][]
     */
    private static function regions(array $cells): array
    {
        $regions = [];
        $seen    = [];

        foreach ($cells as $start => $shapes) {
            if (!self::isAmbiguous($shapes) || isset($seen[$start])) {
                continue;
            }

            $region       = [$start];
            $seen[$start] = true;

            for ($i = 0; $i < count($region); $i++) {
                foreach (self::$steps as $step) {
                    $next = $region[$i] + $step;

                    if (self::isAmbiguous($cells[$next]) && !isset($seen[$next])) {
                        $seen[$next] = true;
                        $region[]    = $next;
                    }
                }
            }

            $regions[] = $region;
        }

        return $regions;
    }

    /**
     * @param int[] $cells
     * @param int[] $region
     *
     * @return int[]
     */
    private static function surroundings(array $cells, array $region): array
    {
        $local = [];

        foreach ($region as $index) {
            $local[$index] = $cells[$index];

            foreach (self::$steps as $step) {
                $local[$index + $step] = $cells[$index + $step];
            }
        }

        return $local;
    }

    private static function isAmbiguous(int $shapes): bool
    {
        return ($shapes & ($shapes - 1)) !== 0;
    }

    /**
     * @param int[]   $cells
     * @param int[][] $regions
     *
     * @return array<int, int>
     */
    private static function links(array $cells, array $regions): array
    {
        $links = [];

        foreach ($regions as $region) {
            foreach ($region as $index) {
                foreach (self::$steps as $direction => $step) {
                    $next = $index + $step;

                    if ($cells[$next] === 0 || self::isAmbiguous($cells[$next])) {
                        continue;
                    }

                    $from = $direction ^ 1;

                    if (!in_array($from, self::$exits[$cells[$next]], true)) {
                        continue;
                    }

                    while (!self::isAmbiguous($cells[$next])) {
                        $exit = self::$turns[$cells[$next]][$from];
                        $next += self::$steps[$exit];
                        $from = $exit ^ 1;
                    }

                    $links[$index * 4 + $direction] = $next * 4 + $from;
                }
            }
        }

        return $links;
    }

    /**
     * @param int[]               $cells
     * @param int[]               $region
     * @param array<int, int>     $members
     *
     * @return array<int, array{key: string, pairs: int[], cells: int[]}>
     */
    private static function fill(array $cells, array $region, array $members): array
    {
        $branch = null;
        $fewest = PHP_INT_MAX;

        foreach ($region as $index) {
            $count = self::$counts[$cells[$index]];

            if ($count > 1 && $count < $fewest) {
                $branch = $index;
                $fewest = $count;

                if ($count === 2) {
                    break;
                }
            }
        }

        if ($branch === null) {
            $pairs = self::pairs($cells, $region, $members);

            return $pairs === null ? [] : [$pairs];
        }

        $found = [];

        foreach (self::$times as $shape => $unused) {
            if (($cells[$branch] & $shape) === 0) {
                continue;
            }

            $attempt          = $cells;
            $attempt[$branch] = $shape;

            $neighbours = [];

            foreach (self::$steps as $step) {
                if (self::isAmbiguous($cells[$branch + $step])) {
                    $neighbours[] = $branch + $step;
                }
            }

            if (!self::propagate($attempt, $neighbours)) {
                continue;
            }

            array_push($found, ...self::fill($attempt, $region, $members));
        }

        return $found;
    }

    /**
     * @param int[]           $cells
     * @param int[]           $region
     * @param array<int, int> $members
     */
    private static function hasClosedLoop(array $cells, array $region, array $members): bool
    {
        $visited = [];

        foreach ($region as $start) {
            if (self::isAmbiguous($cells[$start]) || isset($visited[$start])) {
                continue;
            }

            $index = $start;
            $from  = self::$exits[$cells[$start]][0];

            while (true) {
                $visited[$index] = true;
                $index          += self::$steps[$from];

                if ($index === $start) {
                    return true;
                }

                if (!isset($members[$index]) || self::isAmbiguous($cells[$index]) || isset($visited[$index])) {
                    break;
                }

                $from = self::$turns[$cells[$index]][$from ^ 1];
            }

        }

        return false;
    }

    /**
     * @param int[]           $cells
     * @param int[]           $region
     * @param array<int, int> $members
     *
     * @return array{key: string, pairs: int[], cells: int[]}|null
     */
    private static function pairs(array $cells, array $region, array $members): ?array
    {
        $pairs   = [];
        $visited = [];

        foreach ($region as $start) {
            foreach (self::$exits[$cells[$start]] as $direction) {
                if (isset($members[$start + self::$steps[$direction]])) {
                    continue;
                }

                $index = $start;
                $from  = $direction;
                $stop  = null;

                while ($stop === null) {
                    $visited[$index] = true;
                    $exit            = self::$turns[$cells[$index]][$from];
                    $next            = $index + self::$steps[$exit];

                    if (isset($members[$next])) {
                        $index = $next;
                        $from  = $exit ^ 1;
                    } else {
                        $stop = $index * 4 + $exit;
                    }
                }

                $first = $start * 4 + $direction;

                if ($first < $stop) {
                    $pairs[] = $first * self::PORTS + $stop;
                }
            }
        }

        if (count($visited) !== count($region)) {
            return null;
        }

        sort($pairs);

        return [
            'key'   => implode(',', $pairs),
            'pairs' => $pairs,
            'cells' => $cells,
        ];
    }

    /**
     * @param array<int, array<int, array{key: string, pairs: int[], cells: int[]}>> $options
     * @param array<int, int>                                                                    $parents
     *
     * @return int[][]|null
     */
    private static function choose(array $options, int $number, array $parents, int $count): ?array
    {
        if ($number === $count) {
            $roots = [];

            foreach (array_keys($parents) as $port) {
                $roots[self::find($parents, $port)] = true;
            }

            return count($roots) === 1 ? [] : null;
        }

        foreach ($options[$number] as $option) {
            $attempt = $parents;
            $closed  = false;

            foreach ($option['pairs'] as $pair) {
                $a = intdiv($pair, self::PORTS);
                $b = $pair % self::PORTS;

                if (self::find($attempt, $a) === self::find($attempt, $b)) {
                    $closed = true;

                    continue;
                }

                self::union($attempt, $a, $b);
            }

            if ($closed && $number !== $count - 1) {
                continue;
            }

            $rest = self::choose($options, $number + 1, $attempt, $count);

            if ($rest !== null) {
                return [$option['cells'], ...$rest];
            }
        }

        return null;
    }

    /**
     * @param array<int, int> $parents
     */
    private static function find(array &$parents, int $port): int
    {
        while ($parents[$port] !== $port) {
            $parents[$port] = $parents[$parents[$port]];
            $port           = $parents[$port];
        }

        return $port;
    }

    /**
     * @param array<int, int> $parents
     */
    private static function union(array &$parents, int $a, int $b): void
    {
        $parents[self::find($parents, $a)] = self::find($parents, $b);
    }

    /**
     * @param int[] $cells
     */
    private static function sumPrintTimes(array $cells): int
    {
        $total = 0;

        foreach ($cells as $index => $shapes) {
            if ($shapes === 0 || self::isAmbiguous($shapes)) {
                continue;
            }

            $row    = intdiv($index, self::$width) - 1;
            $column = $index % self::$width - 1;

            $total += self::$times[$shapes] * (1 + $row + self::COLUMN_FACTOR * $column);
        }

        return $total;
    }
}
