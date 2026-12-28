<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(protected string $title, protected string $date)
    {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('%d records. %s', $count, $this->stamp($this->date));
    }

    final public function export(array $rows): string
    {
        if (!$rows) {
            throw new InvalidArgumentException('Cannot export an empty list of rows');
        }

        $columns = array_keys(current($rows));
        $text = $this->formatHeader($columns) . "\n";

        foreach ($rows as $row) {
            if (array_keys($row) !== $columns) {
                throw new InvalidArgumentException('Rows must all have the same columns');
            }
            $text .= $this->formatRow($row) . "\n";
        }

        return $text . $this->formatFooter(count($rows)) . "\n";
    }
}
