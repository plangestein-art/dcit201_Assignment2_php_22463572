<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q4 - Abstraction
 */

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $header = '| ' . implode(' | ', $columns) . ' |';
        $divider = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';
        return "# {$this->title}\n\n{$header}\n{$divider}";
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_map(static fn ($v): string => (string) $v, array_values($row))) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }
}
