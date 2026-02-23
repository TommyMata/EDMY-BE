<?php

namespace App\Helpers;

use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CsvExportHelper
{
    private const UTF8_BOM = "\xEF\xBB\xBF";

    // Characters that cause issues in Excel/PowerBI
    private const CHAR_REPLACEMENTS = [
        "\xE2\x80\x93" => '-',  // en-dash (–)
        "\xE2\x80\x94" => '-',  // em-dash (—)
        "\xE2\x80\x98" => "'",  // left single quote (')
        "\xE2\x80\x99" => "'",  // right single quote (')
        "\xE2\x80\x9C" => '"',  // left double quote (")
        "\xE2\x80\x9D" => '"',  // right double quote (")
    ];

    public static function exportWithBom(Collection $data, array $headings, string $filename): StreamedResponse
    {
        $callback = function() use ($data, $headings) {
            $file = fopen('php://output', 'w');

            fwrite($file, self::UTF8_BOM);
            fputcsv($file, $headings);

            foreach ($data as $row) {
                $rowData = is_array($row) ? $row : $row->toArray();
                $rowData = array_map([self::class, 'normalizeValue'], $rowData);
                fputcsv($file, $rowData);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ]);
    }

    public static function exportFromExportClass(object $export, string $filename): StreamedResponse
    {
        $data = $export->collection();
        $headings = method_exists($export, 'headings') ? $export->headings() : [];

        return self::exportWithBom($data, $headings, $filename);
    }

    private static function normalizeValue($value)
    {
        if (!is_string($value) || $value === '') {
            return $value;
        }

        return str_replace(
            array_keys(self::CHAR_REPLACEMENTS),
            array_values(self::CHAR_REPLACEMENTS),
            $value
        );
    }
}
