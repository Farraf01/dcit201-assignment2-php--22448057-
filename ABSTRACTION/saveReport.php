<?php
declare(strict_types=1);

// RICHMOND FIIFI ANSAH 22448057 Q4 ABSTRACTION


require_once 'Exportable.php';

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {

    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $filename = basename($basename) . '.' . $e->getFileExtension();

    $filePath = $directory . '/' . $filename;

    $content = $e->export($rows);

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException("Unable to save report.");
    }

    return 'output/' . $filename;
}