<?php

declare(strict_types=1);

namespace IanFlanagan\PhpstanRules\NoPhpdocParamTypesBeyondNativeInDrivingAdapters;

/**
 * File paths, compared by their segments, with `/` and `\` alike
 */
final readonly class Paths
{
    private function __construct()
    {
    }

    /**
     * The path's segments, made absolute against the working directory where it is relative,
     * without `.` segments and with each `..` segment applied to the one before
     *
     * @return list<string>
     */
    public static function absolute(string $workingDirectory, string $path): array
    {
        $isAbsolute = preg_match('~^([/\\\\]|[A-Za-z]:[/\\\\]|[a-z][a-z0-9+.-]*://)~i', $path) === 1;
        $segments = [];

        foreach (preg_split('~[/\\\\]+~', $isAbsolute ? $path : $workingDirectory . '/' . $path) ?: [] as $index => $segment) {
            if ($segment === '..') {
                array_pop($segments);
            } elseif ($segment !== '.' && ($segment !== '' || $index === 0)) {
                $segments[] = $segment;
            }
        }

        return $segments;
    }

    /**
     * Whether the file is in the directory, or in a directory within it
     *
     * @param list<string> $directory
     * @param list<string> $file
     */
    public static function contains(array $directory, array $file): bool
    {
        return count($file) > count($directory) && array_slice($file, 0, count($directory)) === $directory;
    }
}
