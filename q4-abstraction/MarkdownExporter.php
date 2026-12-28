<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_map(fn ($c) => '---', $columns);

        return "# {$this->title}\n\n" . $this->tableRow($columns) . "\n" . $this->tableRow($divider);
    }

    protected function formatRow(array $row): string
    {
        return $this->tableRow(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return "\n_" . parent::formatFooter($count) . '_';
    }

    private function tableRow(array $cells): string
    {
        $cells = array_map(fn ($c) => str_replace('|', '\|', (string) $c), $cells);

        return '| ' . implode(' | ', $cells) . ' |';
    }
}
