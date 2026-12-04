<?php

declare(strict_types = 1);

namespace Gklvns\AdventOfCode;

use ReflectionClass;

final class TaskLocator
{
    /**
     * @return array<int, class-string<Task>>
     */
    public static function find(int $year, ?int $day = null): array
    {
        $tasks = [];

        foreach (glob(sprintf('%s/src/Year%d/*.php', File::root(), $year)) ?: [] as $path) {
            $class = sprintf('%s\\Year%d\\%s', __NAMESPACE__, $year, basename($path, '.php'));

            if (!class_exists($class) || !is_subclass_of($class, Task::class)) {
                continue;
            }

            if (new ReflectionClass($class)->isAbstract()) {
                continue;
            }

            $tasks[$class::day()] = $class;
        }

        ksort($tasks);

        return $day === null ? $tasks : array_intersect_key($tasks, [$day => true]);
    }
}
