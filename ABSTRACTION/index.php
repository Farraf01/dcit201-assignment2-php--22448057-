<?php
declare(strict_types=1);

// RICHMOND FIIFI ANSAH 22448057 Q4 ABSTRACTION


require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

echo "===== STUDENT SCORE REPORTS =====\n\n";

// Student scores
$rows = [
    [
        'Student' => 'John Mensah',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Student' => 'Mary Owusu',
        'Course' => 'DCIT 202',
        'Score' => 76
    ],
    [
        'Student' => 'Peter Asare',
        'Course' => 'DCIT 203',
        'Score' => 63
    ]
];

// Create exporters
$csvExporter = new CsvExporter(
    "Student Lab Scores",
    "2026-12-28"
);

$markdownExporter = new MarkdownExporter(
    "Student Lab Scores",
    "2026-12-28"
);

// Export CSV
echo "===== CSV REPORT =====\n\n";

$csvReport = $csvExporter->export($rows);

echo $csvReport . "\n\n";

// Export Markdown
echo "===== MARKDOWN REPORT =====\n\n";

$markdownReport = $markdownExporter->export($rows);

echo $markdownReport . "\n\n";

// Save both reports
echo "===== SAVING REPORTS =====\n";

try {
    $csvPath = saveReport(
        $csvExporter,
        $rows,
        "student-scores"
    );

    echo "CSV saved to: " . $csvPath . "\n";

    $markdownPath = saveReport(
        $markdownExporter,
        $rows,
        "student-scores"
    );

    echo "Markdown saved to: " . $markdownPath . "\n";

} catch (RuntimeException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test abstract class
echo "\n===== TESTING ABSTRACT CLASS =====\n";

try {
    $report = new ReportExporter(
        "Student Report",
        "2026-12-28"
    );

} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class.\n";
}
