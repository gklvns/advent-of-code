<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2022;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class NoSpaceLeftOnDevice extends Task
{
    private const int SMALL_DIRECTORY = 100000;
    private const int DISK_SIZE       = 70000000;
    private const int REQUIRED_SPACE  = 30000000;

    public static function day(): int
    {
        return 7;
    }

    protected static function parse(string $file): array
    {
        $sizes = ['/' => 0];
        $path  = [];

        foreach (File::lines($file) as $line) {
            $line = trim($line);

            if (preg_match('/^\$ cd (.+)$/', $line, $matches)) {
                match ($matches[1]) {
                    '/' => $path = [],
                    '..' => array_pop($path),
                    default => $path[] = $matches[1],
                };
            } elseif (preg_match('/^(\d+) /', $line, $matches)) {
                $current = '';

                $sizes['/'] += (int) $matches[1];

                foreach ($path as $directory) {
                    $current         .= '/' . $directory;
                    $sizes[$current] = ($sizes[$current] ?? 0) + (int) $matches[1];
                }
            }
        }

        return $sizes;
    }

    protected static function partOne(array $sizes): int
    {
        return array_sum(array_filter($sizes, static fn (int $size): bool => $size <= self::SMALL_DIRECTORY));
    }

    protected static function partTwo(array $sizes): int
    {
        $needed = self::REQUIRED_SPACE - (self::DISK_SIZE - $sizes['/']);

        return min(array_filter($sizes, static fn (int $size): bool => $size >= $needed));
    }
}
