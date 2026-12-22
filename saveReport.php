<?php
declare(strict_types=1);

// Name:Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/Exportable.php';

// Saves the export as output/<basename>.<extension> and returns that path.
// The path is relative to the folder you run the program from (php index.php).
function saveReport(Exportable $e, array $rows, string $basename): string
{
    // Only safe file names: stops names like "../x" from writing outside output/
    if (!preg_match('/^[A-Za-z0-9_-]+\z/', $basename)) {
        throw new InvalidArgumentException('Base name may only contain letters, digits, _ and -.');
    }

    $folder = 'output';
    if (!is_dir($folder) && !mkdir($folder, 0777, true) && !is_dir($folder)) {
        throw new RuntimeException('Could not create the output folder.');
    }

    $path = $folder . '/' . $basename . '.' . $e->getFileExtension();
    if (file_put_contents($path, $e->export($rows)) === false) {
        throw new RuntimeException("Could not write $path.");
    }
    return $path;
}