<?php
declare(strict_types=1);

// Name:Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    // The title is a heading, followed by the table header and its separator line
    protected function formatHeader(array $columns): string
    {
        $separator = array_fill(0, count($columns), '---');
        return '# ' . $this->title . "\n\n"
            . $this->toTableLine($columns) . "\n"
            . $this->toTableLine($separator);
    }

    protected function formatRow(array $row): string
    {
        return $this->toTableLine(array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return "\n*" . parent::formatFooter($count) . '*';
    }

    public function getFileExtension(): string
    {
        return 'md';
    }

    private function toTableLine(array $values): string
    {
        $cells = array_map(
            fn ($value): string => str_replace('|', '\\|', (string) $value),
            $values
        );
        return '| ' . implode(' | ', $cells) . ' |';
    }
}