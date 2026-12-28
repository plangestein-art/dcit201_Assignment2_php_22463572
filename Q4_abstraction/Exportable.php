<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q4 - Abstraction
 */

interface Exportable
{
    /** @param array<int, array<string, scalar>> $rows */
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
