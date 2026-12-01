<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Neutralizes spreadsheet formula injection in CSV export cells.
 */
class CsvSanitizer
{
    /**
     * Sanitize a single CSV cell value against formula execution (=, +, -, @, tab, CR).
     */
    public static function cell(mixed $value): string
    {
        if ($value === null) {
            return '';
        }

        $string = (string) $value;

        if ($string === '') {
            return '';
        }

        if (in_array($string[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'".$string;
        }

        return $string;
    }

    /**
     * Sanitize every cell in an exported CSV row.
     *
     * @param  array<int, mixed>  $values
     * @return array<int, string>
     */
    public static function row(array $values): array
    {
        return array_map(static fn (mixed $value): string => static::cell($value), $values);
    }
}
