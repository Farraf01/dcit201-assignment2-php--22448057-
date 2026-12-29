<?php
declare(strict_types=1);

// RICHMOND FIIFI ANSAH 22448057 Q4 ABSTRACTION


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}