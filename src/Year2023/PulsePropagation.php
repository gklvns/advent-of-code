<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class PulsePropagation extends Task
{
    private const int PRESSES = 1000;

    private static array $types   = [];
    private static array $targets = [];
    private static array $sources = [];
    private static array $flips   = [];
    private static array $memory  = [];

    public static function run(string $file): void
    {
        self::$types   = [];
        self::$targets = [];
        self::$sources = [];

        foreach (File::lines($file) as $line) {
            [$name, $targets] = explode(' -> ', trim($line));

            $type = in_array($name[0], ['%', '&'], true) ? $name[0] : 'b';
            $name = $type === 'b' ? $name : substr($name, 1);

            self::$types[$name]   = $type;
            self::$targets[$name] = explode(', ', $targets);

            foreach (self::$targets[$name] as $target) {
                self::$sources[$target][] = $name;
            }
        }

        self::reset();

        $low  = 0;
        $high = 0;

        for ($press = 0; $press < self::PRESSES; $press++) {
            [$pressLow, $pressHigh] = self::press(static fn (string $from, string $to, bool $pulse): null => null);

            $low  += $pressLow;
            $high += $pressHigh;
        }

        self::result($low * $high);

        if (!isset(self::$sources['rx'])) {
            return;
        }

        $feeder = self::$sources['rx'][0];
        $cycles = [];

        self::reset();

        for ($press = 1; count($cycles) < count(self::$sources[$feeder]); $press++) {
            self::press(static function (string $from, string $to, bool $pulse) use ($feeder, $press, &$cycles): null {
                if ($pulse && $to === $feeder && !isset($cycles[$from])) {
                    $cycles[$from] = $press;
                }

                return null;
            });
        }

        self::result(array_reduce($cycles, Math::lcm(...), 1));
    }

    public static function day(): int
    {
        return 20;
    }

    private static function reset(): void
    {
        self::$flips  = [];
        self::$memory = [];

        foreach (self::$types as $name => $type) {
            self::$flips[$name] = false;

            if ($type === '&') {
                self::$memory[$name] = array_fill_keys(self::$sources[$name] ?? [], false);
            }
        }
    }

    private static function press(callable $observe): array
    {
        $low   = 0;
        $high  = 0;
        $queue = [['button', 'broadcaster', false]];

        for ($i = 0; $i < count($queue); $i++) {
            [$from, $to, $pulse] = $queue[$i];

            $pulse ? $high++ : $low++;

            $observe($from, $to, $pulse);

            $output = match (self::$types[$to] ?? null) {
                'b' => $pulse,
                '%' => $pulse ? null : (self::$flips[$to] = !self::$flips[$to]),
                '&' => self::updateMemory($from, $to, $pulse),
                default => null,
            };

            if ($output === null) {
                continue;
            }

            foreach (self::$targets[$to] as $target) {
                $queue[] = [$to, $target, $output];
            }
        }

        return [$low, $high];
    }

    private static function updateMemory(string $from, string $to, bool $pulse): bool
    {
        self::$memory[$to][$from] = $pulse;

        return in_array(false, self::$memory[$to], true);
    }
}
