<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 4
declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            fn($v) => preg_match('/[",\n]/', (string) $v)
                ? '"' . str_replace('"', '""', (string) $v) . '"'
                : (string) $v,
            array_values($row)
        );
        return implode(',', $cells);
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
