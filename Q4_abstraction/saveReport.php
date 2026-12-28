<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $ext = $e->getFileExtension();
    $path = "{$dir}/{$basename}.{$ext}";
    file_put_contents($path, $e->export($rows) . "\n");

    return "output/{$basename}.{$ext}";
}
