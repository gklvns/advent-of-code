<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2024;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;
use SplMinHeap;

final class DiskFragmenter extends Task
{
    private const int MAX_LENGTH = 9;

    public static function day(): int
    {
        return 9;
    }

    protected static function parse(string $file): array
    {
        $files    = [];
        $free     = [];
        $position = 0;

        foreach (str_split(trim(File::contents($file))) as $index => $digit) {
            $length = (int) $digit;

            if ($index % 2 === 0) {
                $files[] = [$position, $length];
            } else {
                $free[] = [$position, $length];
            }

            $position += $length;
        }

        return [$files, $free];
    }

    protected static function partOne(array $disk): int
    {
        [$files] = $disk;

        $blocks = [];

        foreach ($files as $id => [$start, $length]) {
            for ($i = 0; $i < $length; $i++) {
                $blocks[$start + $i] = $id;
            }
        }

        $total = array_key_last($blocks) + 1;
        $left  = 0;
        $right = $total - 1;

        while ($left < $right) {
            if (isset($blocks[$left])) {
                $left++;
            } elseif (!isset($blocks[$right])) {
                $right--;
            } else {
                $blocks[$left++] = $blocks[$right];

                unset($blocks[$right--]);
            }
        }

        $checksum = 0;

        foreach ($blocks as $position => $id) {
            $checksum += $position * $id;
        }

        return $checksum;
    }

    protected static function partTwo(array $disk): int
    {
        [$files, $free] = $disk;

        $heaps = [];

        for ($size = 1; $size <= self::MAX_LENGTH; $size++) {
            $heaps[$size] = new SplMinHeap();
        }

        foreach ($free as [$start, $length]) {
            if ($length > 0) {
                $heaps[$length]->insert($start);
            }
        }

        $checksum = 0;

        foreach (array_reverse($files, true) as $id => [$start, $length]) {
            $best = null;

            for ($size = $length; $size <= self::MAX_LENGTH; $size++) {
                if ($length > 0 && !$heaps[$size]->isEmpty() && ($best === null || $heaps[$size]->top() < $heaps[$best]->top())) {
                    $best = $size;
                }
            }

            if ($best !== null && $heaps[$best]->top() < $start) {
                $start = $heaps[$best]->extract();

                if ($best > $length) {
                    $heaps[$best - $length]->insert($start + $length);
                }
            }

            $checksum += $id * ($length * $start + $length * ($length - 1) / 2);
        }

        return (int) $checksum;
    }
}
