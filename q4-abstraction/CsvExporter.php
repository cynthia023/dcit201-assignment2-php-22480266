<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map([$this, 'quote'], $columns));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map([$this, 'quote'], array_values($row)));
    }

    private function quote(mixed $value): string
    {
        $text = (string) $value;
        if (strpbrk($text, ",\"\n") === false) {
            return $text;
        }

        return '"' . str_replace('"', '""', $text) . '"';
    }
}
