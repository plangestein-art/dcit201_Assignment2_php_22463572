<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['student' => 'Ama Mensah', 'score' => 88],
    ['student' => 'Kwame Boateng', 'score' => 76],
    ['student' => 'Efua Owusu', 'score' => 92],
];

$csv = new CsvExporter('Lab 1 Scores', '2026-12-28');
$md = new MarkdownExporter('Lab 1 Scores', '2026-12-28');

echo "--- CSV ---\n" . $csv->export($rows) . "\n\n";
echo "--- Markdown ---\n" . $md->export($rows) . "\n\n";

echo "Saved CSV: " . saveReport($csv, $rows, 'lab1-scores') . "\n";
echo "Saved MD: " . saveReport($md, $rows, 'lab1-scores') . "\n";

try {
    (new ReflectionClass(ReportExporter::class))
        ->newInstance('Test', '2026-12-28');
} catch (Throwable $e) {
    echo "Abstract class error: {$e->getMessage()}\n";
}
