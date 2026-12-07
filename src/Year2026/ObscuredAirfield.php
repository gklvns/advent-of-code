<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ObscuredAirfield extends Task
{
    private const array ANCHORS = [1 => [47, 30], 2 => [29, 59], 3 => [56, 35]];

    private const int TARGET = 2026;

    private const array ORIENTATIONS = [
        [1, 0, 0, 1],
        [0, 1, -1, 0],
        [-1, 0, 0, -1],
        [0, -1, 1, 0],
        [-1, 0, 0, 1],
        [1, 0, 0, -1],
        [0, 1, 1, 0],
        [0, -1, -1, 0],
    ];

    /**
     * @var array<int, int[]>
     */
    private static array $wires = [];

    public static function run(string $file): void
    {
        self::$wires = [];

        foreach (File::lines($file) as $line) {
            [$light, $others] = explode('-', $line);

            foreach (explode(',', $others) as $other) {
                self::$wires[(int) $light][] = (int) $other;
                self::$wires[(int) $other][] = (int) $light;
            }
        }

        self::findMiddle();
        self::locate();
    }

    public static function day(): int
    {
        return 6;
    }

    private static function findMiddle(): void
    {
        $side       = (int) sqrt(count(self::$wires));
        $candidates = array_keys(self::$wires);

        foreach (self::corners() as $corner) {
            $distances  = self::distances($corner);
            $candidates = array_filter(
                $candidates,
                static fn (int $light): bool => $distances[$light] === $side - 1,
            );
        }

        self::result(reset($candidates));
    }

    private static function locate(): void
    {
        $side    = (int) sqrt(count(self::$wires));
        $corners = self::corners();
        $fromA   = self::distances($corners[0]);
        $other   = current(array_filter($corners, static fn (int $corner): bool => $fromA[$corner] === $side - 1));
        $fromB   = self::distances($other);

        $position = static fn (int $light): array => [
            ($fromA[$light] - $fromB[$light] + $side - 1) / 2,
            ($fromA[$light] + $fromB[$light] - $side + 1) / 2,
        ];

        $ids    = array_keys(self::ANCHORS);
        $origin = $position($ids[0]);
        $base   = self::ANCHORS[$ids[0]];

        foreach (self::ORIENTATIONS as [$a, $b, $c, $d]) {
            $map = static function (int $light) use ($position, $origin, $base, $a, $b, $c, $d): array {
                [$x, $y] = $position($light);

                return [
                    (int) ($base[0] + $a * ($x - $origin[0]) + $b * ($y - $origin[1])),
                    (int) ($base[1] + $c * ($x - $origin[0]) + $d * ($y - $origin[1])),
                ];
            };

            foreach ($ids as $id) {
                if ($map($id) !== self::ANCHORS[$id]) {
                    continue 2;
                }
            }

            self::result(implode(',', $map(self::TARGET)));

            return;
        }
    }

    /**
     * @return int[]
     */
    private static function corners(): array
    {
        return array_keys(
            array_filter(self::$wires, static fn (array $links): bool => count(array_unique($links)) === 2),
        );
    }

    /**
     * @return array<int, int>
     */
    private static function distances(int $from): array
    {
        $distances = [$from => 0];
        $queue     = [$from];

        for ($i = 0; $i < count($queue); $i++) {
            foreach (self::$wires[$queue[$i]] as $next) {
                if (!isset($distances[$next])) {
                    $distances[$next] = $distances[$queue[$i]] + 1;

                    $queue[] = $next;
                }
            }
        }

        return $distances;
    }
}
