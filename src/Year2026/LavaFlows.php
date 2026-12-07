<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class LavaFlows extends Task
{
    private const array TARGETS = ['SHOVEL', 'X'];

    private const float EPSILON = 1e-9;

    /**
     * @var array<string, array{float[], array<string, float>}>
     */
    private static array $locations = [];

    /**
     * @var array<string, array<string, true>>
     */
    private static array $dependents = [];

    public static function run(string $file): void
    {
        self::$locations  = [];
        self::$dependents = [];

        $equations = [];

        foreach (File::lines($file) as $line) {
            if (preg_match('/^(\w+) is at (-?\d+),(-?\d+)$/', $line, $m)) {
                self::$locations[$m[1]] = [[(float) $m[2], (float) $m[3]], []];
            } elseif (preg_match('/^(\w+) is ([-+]\d+),([-+]\d+) from (\w+)$/', $line, $m)) {
                $equations[] = [[$m[1] => 1, $m[4] => -1], [-(float) $m[2], -(float) $m[3]]];
            } elseif (preg_match('/^(\w+) is between (\w+) and (\w+)$/', $line, $m)) {
                $equations[] = [[$m[1] => 2, $m[2] => -1, $m[3] => -1], [0.0, 0.0]];
            }
        }

        foreach ($equations as [$terms, $constant]) {
            self::solve($terms, $constant);
        }

        foreach (self::TARGETS as $target) {
            [$constant] = self::$locations[$target];

            self::result((int) round($constant[0]) . ',' . (int) round($constant[1]));
        }
    }

    public static function day(): int
    {
        return 7;
    }

    /**
     * @param array<string, float> $terms
     * @param float[]              $constant
     */
    private static function solve(array $terms, array $constant): void
    {
        $free = [];

        foreach ($terms as $name => $factor) {
            if (!isset(self::$locations[$name])) {
                $free[$name] = ($free[$name] ?? 0.0) + $factor;

                continue;
            }

            [$known, $variables] = self::$locations[$name];

            $constant[0] += $factor * $known[0];
            $constant[1] += $factor * $known[1];

            foreach ($variables as $variable => $coefficient) {
                $free[$variable] = ($free[$variable] ?? 0.0) + $factor * $coefficient;
            }
        }

        $free = array_filter($free, static fn (float $factor): bool => abs($factor) > self::EPSILON);

        if ($free === []) {
            return;
        }

        $pivot = null;

        foreach ($free as $name => $factor) {
            if ($pivot === null || abs($factor) > abs($free[$pivot])) {
                $pivot = $name;
            }
        }

        $divisor = $free[$pivot];

        unset($free[$pivot]);

        $definition = [
            [-$constant[0] / $divisor, -$constant[1] / $divisor],
            array_map(static fn (float $factor): float => -$factor / $divisor, $free),
        ];

        foreach (array_keys(self::$dependents[$pivot] ?? []) as $dependent) {
            if (isset(self::$locations[$dependent][1][$pivot])) {
                self::substitute($dependent, $pivot, $definition);
            }
        }

        self::define($pivot, $definition);
    }

    /**
     * @param array{float[], array<string, float>} $definition
     */
    private static function define(string $name, array $definition): void
    {
        self::$locations[$name] = $definition;

        foreach (array_keys($definition[1]) as $variable) {
            self::$dependents[$variable][$name] = true;
        }

        unset(self::$dependents[$name]);
    }

    /**
     * @param array{float[], array<string, float>} $definition
     */
    private static function substitute(string $name, string $variable, array $definition): void
    {
        [$constant, $variables] = self::$locations[$name];

        $factor = $variables[$variable];

        unset($variables[$variable]);

        $constant[0] += $factor * $definition[0][0];
        $constant[1] += $factor * $definition[0][1];

        foreach ($definition[1] as $other => $coefficient) {
            $variables[$other] = ($variables[$other] ?? 0.0) + $factor * $coefficient;
        }

        $variables = array_filter($variables, static fn (float $value): bool => abs($value) > self::EPSILON);

        self::$locations[$name] = [$constant, $variables];

        foreach (array_keys($variables) as $other) {
            self::$dependents[$other][$name] = true;
        }
    }
}
