<?php
declare(strict_types=1);

// Name: Delanyo Worlali Guh
// Student ID: 22438434
// Question 4: Abstraction (Report Exporters)

// A trait: reusable code that any class can pull in with "use".
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}