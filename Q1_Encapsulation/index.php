<?php
declare(strict_types=1);

/*
 * Name: Antwi Baffour Stein Plange
 * Student ID: 22463572
 * Question: Q1 - Encapsulation
 */

require_once __DIR__ . '/StudentRecord.php';

$record = new StudentRecord('12345678', '  Ama Mensah  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";

var_dump($record->addScore('DCIT 201', 84.5));
var_dump($record->addScore('MATH 223', 72.0));
var_dump($record->addScore('STAT 221', 44.0));

echo "Rejected (>100): ";
var_dump($record->addScore('DCIT 203', 105.0));

echo "Rejected (duplicate): ";
var_dump($record->addScore('DCIT 201', 90.0));

echo "Rejected (bad code): ";
var_dump($record->addScore('dcit201', 80.0));

echo "Courses: {$record->getCourseCount()}, Average: {$record->getAverage()}\n";
echo "DCIT 201 grade: {$record->getGrade('DCIT 201')}\n";
echo "MATH 223 grade: {$record->getGrade('MATH 223')}\n";
echo "STAT 221 grade: {$record->getGrade('STAT 221')}\n";
echo "COMP 205 grade: {$record->getGrade('COMP 205')}\n";

try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name error: {$e->getMessage()}\n";
}

try {
    $property = 'scores';
    $record->{$property} = [];
} catch (Throwable $e) {
    echo "Private \$scores access error: {$e->getMessage()}\n";
}

try {
    $property = 'studentId';
    $record->{$property} = '87654321';
} catch (Throwable $e) {
    echo "Readonly \$studentId mutation error: {$e->getMessage()}\n";
}
