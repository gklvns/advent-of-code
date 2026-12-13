<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2023;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Math;
use Gklvns\AdventOfCode\Task;

final class PulsePropagation extends Task
{
    private const int PRESSES = 1000;

    public static function day(): int
    {
        return 20;
    }

    protected static function parse(string $file): array
    {
        $types   = [];
        $targets = [];
        $sources = [];

        foreach (File::lines($file) as $line) {
            [$name, $destinations] = explode(' -> ', trim($line));

            $type = in_array($name[0], ['%', '&'], true) ? $name[0] : 'b';
            $name = $type === 'b' ? $name : substr($name, 1);

            $types[$name]   = $type;
            $targets[$name] = explode(', ', $destinations);

            foreach ($targets[$name] as $target) {
                $sources[$target][] = $name;
            }
        }

        return [$types, $targets, $sources];
    }

    protected static function partOne(array $network): int
    {
        [$types, $targets, $sources] = $network;

        $state = self::initialState($types, $sources);
        $low   = 0;
        $high  = 0;

        for ($press = 0; $press < self::PRESSES; $press++) {
            [$pressLow, $pressHigh] = self::press($types, $targets, $state, static fn (string $from, string $to, bool $pulse): null => null);

            $low  += $pressLow;
            $high += $pressHigh;
        }

        return $low * $high;
    }

    protected static function partTwo(array $network): ?int
    {
        [$types, $targets, $sources] = $network;

        if (!isset($sources['rx'])) {
            return null;
        }

        $feeder = $sources['rx'][0];
        $cycles = [];
        $state  = self::initialState($types, $sources);

        for ($press = 1; count($cycles) < count($sources[$feeder]); $press++) {
            self::press($types, $targets, $state, static function (string $from, string $to, bool $pulse) use ($feeder, $press, &$cycles): null {
                if ($pulse && $to === $feeder && !isset($cycles[$from])) {
                    $cycles[$from] = $press;
                }

                return null;
            });
        }

        return array_reduce($cycles, Math::lcm(...), 1);
    }

    private static function initialState(array $types, array $sources): array
    {
        $flips  = [];
        $memory = [];

        foreach ($types as $name => $type) {
            $flips[$name] = false;

            if ($type === '&') {
                $memory[$name] = array_fill_keys($sources[$name] ?? [], false);
            }
        }

        return ['flips' => $flips, 'memory' => $memory];
    }

    private static function press(array $types, array $targets, array &$state, callable $observe): array
    {
        $low   = 0;
        $high  = 0;
        $queue = [['button', 'broadcaster', false]];

        for ($i = 0; $i < count($queue); $i++) {
            [$from, $to, $pulse] = $queue[$i];

            $pulse ? $high++ : $low++;

            $observe($from, $to, $pulse);

            $output = match ($types[$to] ?? null) {
                'b' => $pulse,
                '%' => $pulse ? null : ($state['flips'][$to] = !$state['flips'][$to]),
                '&' => self::updateMemory($state, $from, $to, $pulse),
                default => null,
            };

            if ($output === null) {
                continue;
            }

            foreach ($targets[$to] as $target) {
                $queue[] = [$to, $target, $output];
            }
        }

        return [$low, $high];
    }

    private static function updateMemory(array &$state, string $from, string $to, bool $pulse): bool
    {
        $state['memory'][$to][$from] = $pulse;

        return in_array(false, $state['memory'][$to], true);
    }
}
