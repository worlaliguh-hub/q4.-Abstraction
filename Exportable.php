<?php
declare(strict_types=1);

// Name: Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

// The contract: anything that can export rows must provide these two methods.
interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}