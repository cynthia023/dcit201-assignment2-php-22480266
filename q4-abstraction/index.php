<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['id' => '10456789', 'name' => 'Naana Boadu', 'lab' => 'Lab 4', 'score' => 16],
    ['id' => '10456790', 'name' => 'Yaa Serwaa', 'lab' => 'Lab 4', 'score' => 19.5],
    ['id' => '10456791', 'name' => 'Quartey, Nii', 'lab' => 'Lab 4', 'score' => 13],
    ['id' => '10456792', 'name' => 'Efe "Kay" Dogbe', 'lab' => 'Lab 4', 'score' => 17.5],
];

$csv = new CsvExporter('DCIT 201 Lab 4 Scores', '2026-12-28');
$markdown = new MarkdownExporter('DCIT 201 Lab 4 Scores', '2026-12-28');

echo "--- CSV, extension " . $csv->getFileExtension() . " ---\n";
echo $csv->export($rows);
echo "\n--- Markdown, extension " . $markdown->getFileExtension() . " ---\n";
echo $markdown->export($rows);

echo "\n--- Saving ---\n";
foreach ([$csv, $markdown] as $exporter) {
    echo saveReport($exporter, $rows, 'lab4_scores') . "\n";
}

echo "\n--- Must fail ---\n";
try {
    new ReportExporter('Whatever', '2026-12-28');
} catch (Error $e) {
    echo '1. ' . $e->getMessage() . "\n";
}
try {
    $csv->export([]);
} catch (InvalidArgumentException $e) {
    echo '2. ' . $e->getMessage() . "\n";
}
try {
    $markdown->export([['a' => 1], ['b' => 2]]);
} catch (InvalidArgumentException $e) {
    echo '3. ' . $e->getMessage() . "\n";
}
try {
    saveReport($csv, $rows, '..\\secret');
} catch (InvalidArgumentException $e) {
    echo '4. ' . $e->getMessage() . "\n";
}
