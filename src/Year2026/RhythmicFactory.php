<?php

declare(strict_types=1);

namespace Gklvns\AdventOfCode\Year2026;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RhythmicFactory extends Task
{
    private const int PRESSES = 3;

    private const int LIMIT = 9999;

    /**
     * @var string[]
     */
    private static array $buttons = [];

    public static function run(string $file): void
    {
        preg_match_all('/\[([^]]+)]/', File::contents($file), $matches);

        self::$buttons = $matches[1];

        self::sumReachable(self::PRESSES);
        self::sumReachable(null, self::LIMIT);
    }

    public static function day(): int
    {
        return 5;
    }

    private static function sumReachable(?int $presses, ?int $limit = null): void
    {
        $seen     = ['0' => true];
        $frontier = [0];

        for ($press = 0; $frontier !== [] && ($presses === null || $press < $presses); $press++) {
            $next = [];

            foreach ($frontier as $value) {
                foreach (self::$buttons as $button) {
                    $result = self::press($button, $value);

                    if ($limit !== null && $result > $limit) {
                        continue;
                    }

                    if (!isset($seen[$result])) {
                        $seen[$result] = true;
                        $next[]        = $result;
                    }
                }
            }

            $frontier = $next;
        }

        self::result(array_sum(array_keys($seen)));
    }

    private static function press(string $button, int $value): int
    {
        return match (true) {
            $button === 'oct'                 => (int) decoct($value),
            $button === 'bksp'                => intdiv($value, 10),
            $button[0] === '*'                => $value * (int) substr($button, 1),
            $button[0] === '/'                => intdiv($value, (int) substr($button, 1)),
            str_contains($button, '->')       => self::replace($button, $value),
            default                           => $value === 0 ? (int) $button : (int) ($value . $button),
        };
    }

    private static function replace(string $button, int $value): int
    {
        [$from, $to] = explode('->', $button);

        return (int) str_replace($from, $to, (string) $value);
    }
}
