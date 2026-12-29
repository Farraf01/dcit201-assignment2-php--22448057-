<?php
declare(strict_types=1);

// RICHMOND FIIFI ANSAH 22448057 Q4 ABSTRACTION


interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}