<?php
declare(strict_types=1);

// Name:Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

$rows = [
    ['name' => 'Ama Mensah',       'course' => 'DCIT 201', 'score' => 85],
    ['name' => 'Kofi Boateng',     'course' => 'DCIT 201', 'score' => 72.5],
    ['name' => 'Yaa, Asantewaa',   'course' => 'DCIT 201', 'score' => 91],
    ['name' => 'Kwame "KB" Owusu', 'course' => 'DCIT 201', 'score' => 58],
];
$date = '2026-12-22';

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', $date),
    new MarkdownExporter('DCIT 201 Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo '=== ' . get_class($exporter) . ' (.' . $exporter->getFileExtension() . ') ===' . PHP_EOL;
    echo $exporter->export($rows) . PHP_EOL;
}

echo "=== Saving files ===" . PHP_EOL;
foreach ($exporters as $exporter) {
    echo 'Saved: ' . saveReport($exporter, $rows, 'scores') . PHP_EOL;
}

echo PHP_EOL . "=== Rules that must fail ===" . PHP_EOL;

try {
    $report = new ReportExporter('Title', $date);
} catch (Error $e) {
    echo 'new ReportExporter: ' . $e->getMessage() . PHP_EOL;
}

try {
    (new CsvExporter('Empty', $date))->export([]);
} catch (InvalidArgumentException $e) {
    echo 'No rows: ' . $e->getMessage() . PHP_EOL;
}

try {
    (new CsvExporter('Uneven', $date))->export([
        ['name' => 'Ama', 'score' => 85],
        ['name' => 'Kofi'],
    ]);
} catch (InvalidArgumentException $e) {
    echo 'Uneven rows: ' . $e->getMessage() . PHP_EOL;
}

try {
    saveReport(new CsvExporter('Bad', $date), $rows, '../escape');
} catch (InvalidArgumentException $e) {
    echo 'Unsafe file name: ' . $e->getMessage() . PHP_EOL;
}