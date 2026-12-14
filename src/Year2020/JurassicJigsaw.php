<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class JurassicJigsaw extends Task
{
    private const array MONSTER = [
        '                  # ',
        '#    ##    ##    ###',
        ' #  #  #  #  #  #   ',
    ];

    public static function day(): int
    {
        return 20;
    }

    protected static function parse(string $file): array
    {
        $tiles = [];

        foreach (preg_split('/\R\R/', trim(File::contents($file))) as $block) {
            $lines = array_map(trim(...), preg_split('/\R/', trim($block)));

            preg_match('/\d+/', array_shift($lines), $id);

            $tiles[(int) $id[0]] = $lines;
        }

        return $tiles;
    }

    protected static function partOne(array $tiles): int
    {
        $edges = self::edgeCounts($tiles);

        return array_product(
            array_keys(
                array_filter(
                    $tiles,
                    static fn (array $tile): bool => self::unmatchedEdges($tile, $edges) === 2,
                ),
            ),
        );
    }

    protected static function partTwo(array $tiles): int
    {
        $image = self::assemble($tiles);

        foreach (self::orientations($image) as $orientation) {
            $monsters = self::findMonsters($orientation);

            if ($monsters !== []) {
                return substr_count(implode('', $orientation), '#') - count($monsters);
            }
        }

        return substr_count(implode('', $image), '#');
    }

    private static function assemble(array $tiles): array
    {
        $edges = self::edgeCounts($tiles);
        $size  = (int) sqrt(count($tiles));
        $used  = [];
        $grid  = [];

        foreach ($tiles as $id => $tile) {
            if (self::unmatchedEdges($tile, $edges) !== 2) {
                continue;
            }

            foreach (self::orientations($tile) as $orientation) {
                if ($edges[self::canonical($orientation[0])] === 1 && $edges[self::canonical(
                        self::column($orientation, 0),
                    )] === 1) {
                    $grid[0][0] = $orientation;
                    $used[$id]  = true;

                    break 2;
                }
            }
        }

        for ($y = 0; $y < $size; $y++) {
            for ($x = 0; $x < $size; $x++) {
                if (isset($grid[$y][$x])) {
                    continue;
                }

                foreach ($tiles as $id => $tile) {
                    if (isset($used[$id])) {
                        continue;
                    }

                    foreach (self::orientations($tile) as $orientation) {
                        $fitsLeft = $x === 0 || self::column($orientation, 0) === self::column($grid[$y][$x - 1], -1);
                        $fitsTop  = $y === 0 || $orientation[0] === end($grid[$y - 1][$x]);

                        if ($fitsLeft && $fitsTop) {
                            $grid[$y][$x] = $orientation;
                            $used[$id]    = true;

                            continue 3;
                        }
                    }
                }
            }
        }

        $image = [];

        foreach ($grid as $row) {
            $height = count($row[0]) - 2;

            for ($line = 1; $line <= $height; $line++) {
                $image[] = implode('', array_map(static fn (array $tile): string => substr($tile[$line], 1, -1), $row));
            }
        }

        return $image;
    }

    private static function findMonsters(array $image): array
    {
        $cells = [];

        foreach (self::MONSTER as $y => $row) {
            foreach (str_split($row) as $x => $char) {
                if ($char === '#') {
                    $cells[] = [$y, $x];
                }
            }
        }

        $height = count($image);
        $width = strlen($image[0]);
        $monsters = [];

        for ($y = 0; $y + count(self::MONSTER) <= $height; $y++) {
            for ($x = 0; $x + strlen(self::MONSTER[0]) <= $width; $x++) {
                if (array_all($cells, static fn (array $cell): bool => $image[$y + $cell[0]][$x + $cell[1]] === '#')) {
                    foreach ($cells as $cell) {
                        $monsters[($y + $cell[0]) * $width + $x + $cell[1]] = true;
                    }
                }
            }
        }

        return $monsters;
    }

    private static function edgeCounts(array $tiles): array
    {
        $counts = [];

        foreach ($tiles as $tile) {
            foreach (self::edges($tile) as $edge) {
                $counts[self::canonical($edge)] = ($counts[self::canonical($edge)] ?? 0) + 1;
            }
        }

        return $counts;
    }

    private static function unmatchedEdges(array $tile, array $counts): int
    {
        return count(
            array_filter(self::edges($tile), static fn (string $edge): bool => $counts[self::canonical($edge)] === 1),
        );
    }

    private static function edges(array $tile): array
    {
        return [$tile[0], end($tile), self::column($tile, 0), self::column($tile, -1)];
    }

    private static function canonical(string $edge): string
    {
        return min($edge, strrev($edge));
    }

    private static function column(array $tile, int $index): string
    {
        return implode(
            '',
            array_map(static fn (string $row): string => $row[$index < 0 ? strlen($row) + $index : $index], $tile),
        );
    }

    private static function orientations(array $grid): array
    {
        $orientations = [];

        for ($turn = 0; $turn < 4; $turn++) {
            $orientations[] = $grid;
            $orientations[] = array_map(strrev(...), $grid);

            $grid = self::rotate($grid);
        }

        return $orientations;
    }

    private static function rotate(array $grid): array
    {
        $rotated = [];

        for ($x = 0, $width = strlen($grid[0]); $x < $width; $x++) {
            $rotated[] = strrev(self::column($grid, $x));
        }

        return $rotated;
    }
}
