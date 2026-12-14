<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class PassportProcessing extends Task
{
    private const array REQUIRED = ['byr', 'iyr', 'eyr', 'hgt', 'hcl', 'ecl', 'pid'];

    private const array EYE_COLORS = ['amb', 'blu', 'brn', 'gry', 'grn', 'hzl', 'oth'];

    public static function day(): int
    {
        return 4;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $block): array {
                preg_match_all('/(\w+):(\S+)/', $block, $matches);

                return array_combine($matches[1], $matches[2]);
            },
            preg_split('/\R\R/', trim(File::contents($file))),
        );
    }

    protected static function partOne(array $passports): int
    {
        return count(array_filter($passports, self::hasRequiredFields(...)));
    }

    protected static function partTwo(array $passports): int
    {
        return count(array_filter($passports, self::isValid(...)));
    }

    private static function hasRequiredFields(array $passport): bool
    {
        return array_all(self::REQUIRED, static fn (string $field): bool => isset($passport[$field]));
    }

    private static function isValid(array $passport): bool
    {
        return self::hasRequiredFields($passport)
            && self::inRange($passport['byr'], '/^\d{4}$/', 1920, 2002)
            && self::inRange($passport['iyr'], '/^\d{4}$/', 2010, 2020)
            && self::inRange($passport['eyr'], '/^\d{4}$/', 2020, 2030)
            && self::validHeight($passport['hgt'])
            && preg_match('/^#[0-9a-f]{6}$/', $passport['hcl']) === 1
            && in_array($passport['ecl'], self::EYE_COLORS, true)
            && preg_match('/^\d{9}$/', $passport['pid']) === 1;
    }

    private static function inRange(string $value, string $pattern, int $minimum, int $maximum): bool
    {
        return preg_match($pattern, $value) === 1 && (int) $value >= $minimum && (int) $value <= $maximum;
    }

    private static function validHeight(string $height): bool
    {
        if (preg_match('/^(\d+)(cm|in)$/', $height, $matches) !== 1) {
            return false;
        }

        return $matches[2] === 'cm'
            ? (int) $matches[1] >= 150 && (int) $matches[1] <= 193
            : (int) $matches[1] >= 59 && (int) $matches[1] <= 76;
    }
}
