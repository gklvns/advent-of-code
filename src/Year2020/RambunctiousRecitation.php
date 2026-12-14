<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode\Year2020;

use Gklvns\AdventOfCode\File;
use Gklvns\AdventOfCode\Task;

final class RambunctiousRecitation extends Task
{
    private const int SHORT_TURN = 2020;
    private const int LONG_TURN  = 30000000;

    public static function day(): int
    {
        return 15;
    }

    protected static function parse(string $file): array
    {
        return array_map(intval(...), explode(',', trim(File::contents($file))));
    }

    protected static function partOne(array $starting): int
    {
        return self::speak($starting, self::SHORT_TURN);
    }

    protected static function partTwo(array $starting): int
    {
        return self::speak($starting, self::LONG_TURN);
    }

    private static function speak(array $starting, int $turns): int
    {
        $seen = array_fill(0, $turns, 0);

        foreach (array_slice($starting, 0, -1) as $turn => $number) {
            $seen[$number] = $turn + 1;
        }

        $last = end($starting);

        for ($turn = count($starting); $turn < $turns; $turn++) {
            $previous = $seen[$last];

            $seen[$last] = $turn;
            $last        = $previous === 0 ? 0 : $turn - $previous;
        }

        return $last;
    }
}
