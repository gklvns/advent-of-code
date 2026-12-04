<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode;

final class File
{
    public static function contents(string $file): string
    {
        return file_get_contents($file);
    }

    /**
     * @return string[]
     */
    public static function lines(string $file, int $flags = FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES): array
    {
        return file($file, $flags);
    }

    /**
     * Absolute path of a data file, independent of the current working directory.
     */
    public static function path(int $year, int $day, string $file): string
    {
        return sprintf('%s/data/%d/%d/%s', self::root(), $year, $day, $file);
    }

    public static function root(): string
    {
        return dirname(__DIR__);
    }
}
