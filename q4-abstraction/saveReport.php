<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (preg_match('/^[A-Za-z0-9_-]+$/D', $basename) !== 1) {
        throw new InvalidArgumentException('Use only letters, digits, - and _ in the file name');
    }

    if (!is_dir(__DIR__ . '/output')) {
        mkdir(__DIR__ . '/output', 0777, true);
    }

    $path = 'output/' . $basename . '.' . $e->getFileExtension();
    file_put_contents(__DIR__ . '/' . $path, $e->export($rows));

    return $path;
}
