<?php
declare(strict_types=1);

// Name: Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    // Each format decides how a header and a row look
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    // Shared by all formats
    protected function formatFooter(int $count): string
    {
        return 'Total records: ' . $count . ' | ' . $this->stamp($this->date);
    }

    // final: the order of the steps is the same for every format and cannot be changed
    final public function export(array $rows): string
    {
        if ($rows === []) {
            throw new InvalidArgumentException('There are no rows to export.');
        }

        $columns = array_keys(reset($rows));
        foreach ($rows as $row) {
            if (array_keys($row) !== $columns) {
                throw new InvalidArgumentException('Every row must have the same columns.');
            }
        }

        $lines = [$this->formatHeader($columns)];
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));

        return implode("\n", $lines) . "\n";
    }
}