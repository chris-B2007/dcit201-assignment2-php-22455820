<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 4
declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $head = '| ' . implode(' | ', $columns) . ' |';
        $divider = '|' . str_repeat(' --- |', count($columns));
        return '# ' . $this->title . "\n\n" . $head . "\n" . $divider;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map('strval', array_values($row))) . ' |';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
