<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2021;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class BeaconScanner extends Task
{
    private const int OVERLAP = 12;

    private static array $rotations = [];

    public static function run(string $file): void
    {
        self::$rotations = self::rotations();

        $scanners = array_map(
            static fn (string $block): array => array_map(
                static fn (string $line): array => array_map(intval(...), explode(',', $line)),
                array_slice(preg_split('/\R/', trim($block)), 1),
            ),
            preg_split('/\R\R/', trim(File::contents($file))),
        );

        $beacons   = [];
        $positions = [[0, 0, 0]];
        $aligned   = [0 => $scanners[0]];
        $queue     = [0];
        $remaining = array_keys(array_slice($scanners, 1, null, true));

        foreach ($scanners[0] as $beacon) {
            $beacons[implode(',', $beacon)] = true;
        }

        for ($i = 0; $i < count($queue); $i++) {
            foreach ($remaining as $key => $index) {
                $match = self::align($aligned[$queue[$i]], $scanners[$index]);

                if ($match === null) {
                    continue;
                }

                [$points, $position] = $match;

                $aligned[$index] = $points;
                $positions[]     = $position;
                $queue[]         = $index;

                foreach ($points as $point) {
                    $beacons[implode(',', $point)] = true;
                }

                unset($remaining[$key]);
            }
        }

        $largest = 0;

        foreach ($positions as $a) {
            foreach ($positions as $b) {
                $largest = max($largest, abs($a[0] - $b[0]) + abs($a[1] - $b[1]) + abs($a[2] - $b[2]));
            }
        }

        self::result(count($beacons));
        self::result($largest);
    }

    public static function day(): int
    {
        return 19;
    }

    private static function align(array $known, array $unknown): ?array
    {
        foreach (self::$rotations as $rotation) {
            $rotated = array_map($rotation, $unknown);
            $votes   = [];

            foreach ($known as $a) {
                foreach ($rotated as $b) {
                    $offset = ($a[0] - $b[0]) . ',' . ($a[1] - $b[1]) . ',' . ($a[2] - $b[2]);

                    if (($votes[$offset] = ($votes[$offset] ?? 0) + 1) >= self::OVERLAP) {
                        $position = array_map(intval(...), explode(',', $offset));

                        return [
                            array_map(
                                static fn (array $point): array => [
                                    $point[0] + $position[0],
                                    $point[1] + $position[1],
                                    $point[2] + $position[2],
                                ],
                                $rotated,
                            ),
                            $position,
                        ];
                    }
                }
            }
        }

        return null;
    }

    private static function rotations(): array
    {
        $rotations = [];

        foreach ([[0, 1, 2], [0, 2, 1], [1, 0, 2], [1, 2, 0], [2, 0, 1], [2, 1, 0]] as $order) {
            foreach (
                [
                    [1, 1, 1],
                    [1, 1, -1],
                    [1, -1, 1],
                    [1, -1, -1],
                    [-1, 1, 1],
                    [-1, 1, -1],
                    [-1, -1, 1],
                    [-1, -1, -1],
                ] as $signs
            ) {
                $inversions  = ($order[0] > $order[1] ? 1 : 0) + ($order[0] > $order[2] ? 1 : 0) + ($order[1] > $order[2] ? 1 : 0);
                $determinant = ($inversions % 2 === 0 ? 1 : -1) * $signs[0] * $signs[1] * $signs[2];

                if ($determinant === 1) {
                    $rotations[] = static fn (array $point): array => [
                        $signs[0] * $point[$order[0]],
                        $signs[1] * $point[$order[1]],
                        $signs[2] * $point[$order[2]],
                    ];
                }
            }
        }

        return $rotations;
    }
}
