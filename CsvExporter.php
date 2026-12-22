<?php
declare(strict_types=1);

// Name:Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return $this->toCsvLine($columns);
    }

    protected function formatRow(array $row): string
    {
        return $this->toCsvLine(array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }

    // Values with a comma, a quote or a line break are wrapped in quotes
    private function toCsvLine(array $values): string
    {
        $cells = array_map(function ($value): string {
            $text = (string) $value;
            if (preg_match('/[",\r\n]/', $text)) {
                $text = '"' . str_replace('"', '""', $text) . '"';
            }
            return $text;
        }, $values);
        return implode(',', $cells);
    }
}