<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SandSlabs extends Task
{
    public static function day(): int
    {
        return 22;
    }

    protected static function parse(string $file): array
    {
        $bricks = array_map(
            static function (string $line): array {
                preg_match_all('/\d+/', $line, $matches);

                return array_map(intval(...), $matches[0]);
            },
            File::lines($file),
        );

        usort($bricks, static fn (array $a, array $b): int => min($a[2], $a[5]) <=> min($b[2], $b[5]));

        return $bricks;
    }

    protected static function partOne(array $bricks): int
    {
        return self::settle($bricks)[0];
    }

    protected static function partTwo(array $bricks): int
    {
        return self::settle($bricks)[1];
    }

    private static function settle(array $bricks): array
    {
        $heights    = [];
        $owners     = [];
        $supporters = [];
        $supporting = [];

        foreach ($bricks as $id => [$x1, $y1, $z1, $x2, $y2, $z2]) {
            $cells = [];

            for ($x = min($x1, $x2); $x <= max($x1, $x2); $x++) {
                for ($y = min($y1, $y2); $y <= max($y1, $y2); $y++) {
                    $cells[] = "$x,$y";
                }
            }

            $floor = 0;

            foreach ($cells as $cell) {
                $floor = max($floor, $heights[$cell] ?? 0);
            }

            $supporters[$id] = [];

            foreach ($cells as $cell) {
                if (($heights[$cell] ?? 0) === $floor && isset($owners[$cell]) && $floor > 0) {
                    $supporters[$id][$owners[$cell]] = true;
                    $supporting[$owners[$cell]][]    = $id;
                }
            }

            $top = $floor + 1 + abs($z2 - $z1);

            foreach ($cells as $cell) {
                $heights[$cell] = $top;
                $owners[$cell]  = $id;
            }
        }

        $safe = 0;
        $fall = 0;

        foreach (array_keys($bricks) as $id) {
            $safe += array_any(
                $supporting[$id] ?? [],
                static fn (int $above): bool => count($supporters[$above]) === 1,
            ) ? 0 : 1;

            $fallen = [$id => true];
            $queue  = [$id];

            for ($i = 0; $i < count($queue); $i++) {
                foreach ($supporting[$queue[$i]] ?? [] as $above) {
                    if (!isset($fallen[$above]) && array_all(
                            array_keys($supporters[$above]),
                            static fn (int $below): bool => isset($fallen[$below]),
                        )) {
                        $fallen[$above] = true;
                        $queue[]        = $above;
                    }
                }
            }

            $fall += count($fallen) - 1;
        }

        return [$safe, $fall];
    }
}
