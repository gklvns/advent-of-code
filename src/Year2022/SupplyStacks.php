<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class SupplyStacks extends Task
{
    public static function day(): int
    {
        return 5;
    }

    protected static function parse(string $file): array
    {
        [$drawing, $procedure] = preg_split('/\R\R/', rtrim(File::contents($file)));

        $rows   = array_reverse(preg_split('/\R/', $drawing));
        $labels = array_shift($rows);
        $stacks = [];

        foreach (str_split($labels) as $position => $label) {
            if ($label === ' ') {
                continue;
            }

            $stacks[(int) $label] = array_values(
                array_filter(
                    array_map(static fn (string $row): string => $row[$position] ?? ' ', $rows),
                    static fn (string $crate): bool => $crate !== ' ',
                ),
            );
        }

        $moves = [];

        foreach (preg_split('/\R/', $procedure) as $line) {
            preg_match_all('/\d+/', $line, $matches);

            $moves[] = array_map(intval(...), $matches[0]);
        }

        return [$stacks, $moves];
    }

    protected static function partOne(array $input): string
    {
        return self::rearrange($input, true);
    }

    protected static function partTwo(array $input): string
    {
        return self::rearrange($input, false);
    }

    private static function rearrange(array $input, bool $reverse): string
    {
        [$stacks, $moves] = $input;

        foreach ($moves as [$count, $from, $to]) {
            $crates = array_splice($stacks[$from], -$count);

            array_push($stacks[$to], ...($reverse ? array_reverse($crates) : $crates));
        }

        ksort($stacks);

        return implode('', array_map(static fn (array $stack): string => end($stack), $stacks));
    }
}
