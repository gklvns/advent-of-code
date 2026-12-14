<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class AllergenAssessment extends Task
{
    public static function day(): int
    {
        return 21;
    }

    protected static function parse(string $file): array
    {
        return array_map(
            static function (string $line): array {
                preg_match('/^(.+) \(contains (.+)\)$/', trim($line), $matches);

                return [explode(' ', $matches[1]), explode(', ', $matches[2])];
            },
            File::lines($file),
        );
    }

    protected static function partOne(array $foods): int
    {
        $suspects = array_merge(...array_values(self::candidates($foods)));
        $safe     = 0;

        foreach ($foods as [$ingredients]) {
            $safe += count(array_diff($ingredients, $suspects));
        }

        return $safe;
    }

    protected static function partTwo(array $foods): string
    {
        $candidates = self::candidates($foods);
        $dangerous  = [];

        while ($candidates !== []) {
            $allergen = array_search(1, array_map(count(...), $candidates), true);

            if ($allergen === false) {
                break;
            }

            $ingredient = reset($candidates[$allergen]);

            $dangerous[$allergen] = $ingredient;

            unset($candidates[$allergen]);

            foreach ($candidates as $other => $ingredients) {
                $candidates[$other] = array_diff($ingredients, [$ingredient]);
            }
        }

        ksort($dangerous);

        return implode(',', $dangerous);
    }

    private static function candidates(array $foods): array
    {
        $candidates = [];

        foreach ($foods as [$ingredients, $allergens]) {
            foreach ($allergens as $allergen) {
                $candidates[$allergen] = isset($candidates[$allergen])
                    ? array_intersect($candidates[$allergen], $ingredients)
                    : $ingredients;
            }
        }

        return $candidates;
    }
}
