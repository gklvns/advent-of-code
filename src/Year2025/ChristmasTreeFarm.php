<?php

namespace Gklvns\AdventOfCode\Year2025;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class ChristmasTreeFarm extends Task
{
    private static array $shapeLines    = [];
    private static array $regionLines   = [];
    private static bool  $parsingShapes = true;
    private static array $shapeVariants = [];
    private static array $bitmaskCache  = [];
    private static array $currentPieces;
    private static array $currentSuffixAreas;
    private static array $currentPlacements;
    private static int   $currentPieceCount;

    public static function run(string $file): void
    {
        foreach (File::lines($file) as $line) {
            $trim = trim($line);
            if ($trim === '') {
                continue;
            }

            if (preg_match('/^\d+x\d+:/', $trim)) {
                self::$parsingShapes = false;
            }

            if (self::$parsingShapes) {
                self::$shapeLines[] = $line;
            } else {
                self::$regionLines[] = $trim;
            }
        }

        $count = 0;

        self::parseShapes(self::$shapeLines);

        foreach (self::$regionLines as $rLine) {
            if (self::solve($rLine)) {
                $count++;
            }
        }

        self::result($count);
    }

    public static function day(): int
    {
        return 12;
    }

    private static function solve(string $regionLine): bool
    {
        if (!preg_match('/^(\d+)x(\d+):\s*(.*)$/', $regionLine, $m)) {
            return false;
        }

        $W      = intval($m[1]);
        $H      = intval($m[2]);
        $counts = preg_split('/\s+/', trim($m[3]));

        $pieces = [];
        foreach ($counts as $shapeId => $count) {
            $count = intval($count);
            for ($i = 0; $i < $count; $i++) {
                $pieces[] = intval($shapeId);
            }
        }

        usort($pieces, function ($a, $b) {
            $sizeA = count(self::$shapeVariants[$a][0]['cells']);
            $sizeB = count(self::$shapeVariants[$b][0]['cells']);

            return $sizeB <=> $sizeA;
        });

        $suffixAreas = array_fill(0, count($pieces) + 1, 0);
        $sum         = 0;
        for ($i = count($pieces) - 1; $i >= 0; $i--) {
            $sum += count(self::$shapeVariants[$pieces[$i]][0]['cells']);

            $suffixAreas[$i] = $sum;
        }

        if ($sum > $W * $H) {
            return false;
        }

        $side = 0;
        foreach (array_unique($pieces) as $shapeId) {
            foreach (self::$shapeVariants[$shapeId] as $variant) {
                $side = max($side, $variant['h'], $variant['w']);
            }
        }

        if ($side > 0 && count($pieces) <= intdiv($W, $side) * intdiv($H, $side)) {
            return true;
        }

        if ($W * $H <= 64 && PHP_INT_SIZE >= 8) {
            return self::solveRegionBitmask($W, $H, $pieces, $suffixAreas, $W * $H);
        }

        if ($W < 64 && PHP_INT_SIZE >= 8) {
            return self::solveRegionRowBitmask($W, $H, $pieces, $suffixAreas, $W * $H);
        }

        $grid = array_fill(0, $W * $H, false);

        return self::backtrack($grid, $W, $H, $pieces, 0, 0, $W * $H, $suffixAreas);
    }

    private static function parseShapes(array $lines): void
    {
        $current = null;
        $buffer  = [];

        foreach ($lines as $line) {
            $trim = trim($line);

            if (preg_match('/^(\d+):$/', $trim, $m)) {
                if ($current !== null && !empty($buffer)) {
                    self::storeShape($current, $buffer);
                }

                $current = intval($m[1]);
                $buffer  = [];
                continue;
            }

            if ($current !== null) {
                $row = [];
                for ($i = 0; $i < strlen($trim); $i++) {
                    $row[] = ($trim[$i] === '#');
                }
                $buffer[] = $row;
            }
        }

        if ($current !== null && !empty($buffer)) {
            self::storeShape($current, $buffer);
        }
    }

    private static function storeShape(int $id, array $grid): void
    {
        $variants = [];
        $current  = $grid;

        for ($i = 0; $i < 2; $i++) {
            for ($r = 0; $r < 4; $r++) {
                $variants[] = $current;
                $current    = self::rotate90($current);
            }

            $current = self::flipH($grid);
        }

        $unique = [];
        foreach ($variants as $v) {
            $hash = self::hashGrid($v);
            if (!isset($unique[$hash])) {
                $unique[$hash] = $v;
            }
        }

        $optimizedVariants = [];
        foreach ($unique as $vGrid) {
            $h = count($vGrid);
            $w = count($vGrid[0]);

            $cells    = [];
            $rowMasks = array_fill(0, $h, 0);

            for ($y = 0; $y < $h; $y++) {
                for ($x = 0; $x < $w; $x++) {
                    if ($vGrid[$y][$x]) {
                        $cells[]      = [$y, $x];
                        $rowMasks[$y] |= (1 << $x);
                    }
                }
            }

            $optimizedVariants[] = [
                'h'         => $h,
                'w'         => $w,
                'cells'     => $cells,
                'row_masks' => $rowMasks,
            ];
        }

        self::$shapeVariants[$id] = $optimizedVariants;
    }

    private static function flipH(array $grid): array
    {
        $new = [];
        foreach ($grid as $row) {
            $new[] = array_reverse($row);
        }

        return $new;
    }

    private static function rotate90(array $grid): array
    {
        $h = count($grid);
        $w = count($grid[0]);

        $new = [];
        for ($x = 0; $x < $w; $x++) {
            $newRow = [];
            for ($y = $h - 1; $y >= 0; $y--) {
                $newRow[] = $grid[$y][$x];
            }
            $new[] = $newRow;
        }

        return $new;
    }

    private static function hashGrid(array $grid): string
    {
        $s = '';
        foreach ($grid as $row) {
            foreach ($row as $cell) {
                $s .= $cell ? '#' : '.';
            }
            $s .= '|';
        }

        return $s;
    }

    private static function solveRegionRowBitmask(
        int $width,
        int $height,
        array $pieces,
        array $suffixAreas,
        int $totalArea,
    ): bool {
        $gridRows = array_fill(0, $height, 0);

        return self::backtrackRowBitmask($gridRows, $width, $height, $pieces, 0, 0, $totalArea, $suffixAreas);
    }

    private static function backtrackRowBitmask(
        array $grid,
        int $width,
        int $height,
        array $pieces,
        int $idx,
        int $lastPlacedIndex,
        int $emptyCount,
        array $suffixAreas,
    ): bool {
        if ($idx >= count($pieces)) {
            return true;
        }
        if ($emptyCount < $suffixAreas[$idx]) {
            return false;
        }

        $shapeId    = $pieces[$idx];
        $startIndex = 0;

        if ($idx > 0 && $shapeId === $pieces[$idx - 1]) {
            $startIndex = $lastPlacedIndex;
        }

        $fullRowMask = (1 << $width) - 1;

        for ($y = 0; $y < $height; $y++) {
            if ($grid[$y] !== $fullRowMask) {
                if ($y * $width > $startIndex) {
                    $startIndex = $y * $width;
                }
                break;
            }
        }

        for ($i = $startIndex; $i < $width * $height; $i++) {
            $y = intdiv($i, $width);
            $x = $i % $width;

            if (($grid[$y] >> $x) & 1) {
                continue;
            }

            foreach (self::$shapeVariants[$shapeId] as $variant) {
                if ($y + $variant['h'] > $height) {
                    continue;
                }
                if ($x + $variant['w'] > $width) {
                    continue;
                }

                $collision = false;
                for ($r = 0; $r < $variant['h']; $r++) {
                    if ($grid[$y + $r] & ($variant['row_masks'][$r] << $x)) {
                        $collision = true;
                        break;
                    }
                }

                if (!$collision) {
                    $rows = $grid;
                    for ($r = 0; $r < $variant['h']; $r++) {
                        $rows[$y + $r] |= ($variant['row_masks'][$r] << $x);
                    }

                    $placedSize = count($variant['cells']);

                    if (self::backtrackRowBitmask(
                        $rows,
                        $width,
                        $height,
                        $pieces,
                        $idx + 1,
                        $i,
                        $emptyCount - $placedSize,
                        $suffixAreas,
                    )) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private static function solveRegionBitmask(int $W, int $H, array $pieces, array $suffixAreas, int $totalArea): bool
    {
        self::$currentPieces      = $pieces;
        self::$currentSuffixAreas = $suffixAreas;
        self::$currentPieceCount  = count($pieces);
        self::$currentPlacements  = [];

        foreach ($pieces as $pId) {
            if (!isset(self::$currentPlacements[$pId])) {
                self::$currentPlacements[$pId] = self::generateBitmaskPlacements($W, $H, $pId);
            }
        }

        return self::backtrackBitmaskFast(0, 0, -1, $totalArea);
    }

    private static function generateBitmaskPlacements(int $W, int $H, int $shapeId): array
    {
        $cacheKey = "$shapeId|$W|$H";
        if (isset(self::$bitmaskCache[$cacheKey])) {
            return self::$bitmaskCache[$cacheKey];
        }

        $masks = [];
        foreach (self::$shapeVariants[$shapeId] as $variant) {
            for ($r = 0; $r <= $H - $variant['h']; $r++) {
                for ($c = 0; $c <= $W - $variant['w']; $c++) {
                    $mask    = 0;
                    $size    = 0;
                    $baseIdx = $r * $W + $c;

                    foreach ($variant['cells'] as $cell) {
                        $idx  = $baseIdx + ($cell[0] * $W) + $cell[1];
                        $mask |= (1 << $idx);
                        $size++;
                    }
                    $masks[] = [$mask, $size];
                }
            }
        }

        $unique = [];
        foreach ($masks as $m) {
            $unique[$m[0]] = $m;
        }
        $final = array_values($unique);

        usort($final, function ($a, $b) {
            $lsbA = $a[0] & -$a[0];
            $lsbB = $b[0] & -$b[0];

            return $lsbA <=> $lsbB;
        });

        self::$bitmaskCache[$cacheKey] = $final;

        return $final;
    }

    private static function backtrackBitmaskFast(
        int $gridMask,
        int $idx,
        int $lastPlacementIndex,
        int $emptyCount,
    ): bool {
        if ($idx >= self::$currentPieceCount) {
            return true;
        }
        if ($emptyCount < self::$currentSuffixAreas[$idx]) {
            return false;
        }

        $inv          = ~$gridMask;
        $firstHoleBit = $inv & -$inv;
        $isExactCover = ($emptyCount === self::$currentSuffixAreas[$idx]);

        $shapeId    = self::$currentPieces[$idx];
        $startIndex = 0;
        if ($idx > 0 && $shapeId === self::$currentPieces[$idx - 1]) {
            $startIndex = $lastPlacementIndex + 1;
        }

        $possiblePlacements = self::$currentPlacements[$shapeId];
        $count              = count($possiblePlacements);

        for ($i = $startIndex; $i < $count; $i++) {
            [$mask, $size] = $possiblePlacements[$i];

            if (($gridMask & $mask) === 0) {
                if ($isExactCover) {
                    if (($mask & $firstHoleBit) === 0) {
                        if (($mask & -$mask) > $firstHoleBit) {
                            break;
                        }
                        continue;
                    }
                }

                if (self::backtrackBitmaskFast($gridMask | $mask, $idx + 1, $i, $emptyCount - $size)) {
                    return true;
                }
            }
        }

        return false;
    }

    private static function backtrack(
        array $grid,
        int $W,
        int $H,
        array $pieces,
        int $idx,
        int $lastPlacedIndex,
        int $emptyCount,
        array $suffixAreas,
    ): bool {
        if ($idx >= count($pieces)) {
            return true;
        }
        if ($emptyCount < $suffixAreas[$idx]) {
            return false;
        }

        $shapeId    = $pieces[$idx];
        $startIndex = 0;
        if ($idx > 0 && $pieces[$idx] === $pieces[$idx - 1]) {
            $startIndex = $lastPlacedIndex;
        }

        for ($i = $startIndex; $i < $W * $H; $i++) {
            $y = intdiv($i, $W);
            $x = $i % $W;

            foreach (self::$shapeVariants[$shapeId] as $variant) {
                if ($y + $variant['h'] > $H) {
                    continue;
                }
                if ($x + $variant['w'] > $W) {
                    continue;
                }

                if (self::canPlace($grid, $W, $variant['cells'], $y, $x)) {
                    $newGrid    = self::place($grid, $W, $variant['cells'], $y, $x);
                    $placedSize = count($variant['cells']);
                    if (self::backtrack(
                        $newGrid,
                        $W,
                        $H,
                        $pieces,
                        $idx + 1,
                        $i,
                        $emptyCount - $placedSize,
                        $suffixAreas,
                    )) {
                        return true;
                    }
                }
            }
        }

        return false;
    }

    private static function canPlace(array $grid, int $W, array $cells, int $offY, int $offX): bool
    {
        foreach ($cells as $c) {
            $idx = ($offY + $c[0]) * $W + ($offX + $c[1]);
            if ($grid[$idx]) {
                return false;
            }
        }

        return true;
    }

    private static function place(array $grid, int $W, array $cells, int $offY, int $offX): array
    {
        foreach ($cells as $c) {
            $grid[($offY + $c[0]) * $W + ($offX + $c[1])] = true;
        }

        return $grid;
    }
}
