// RICHMOND FIIFI ANSAH 22448057 Q1 ENCAPUSLATION

<?php
declare(strict_types=1);

require_once 'StudentRecord.php';

echo "=== STUDENT ACADEMIC RECORD ===\n\n";

try {
    $student = new StudentRecord("12345678", "John Mensah");

    echo "Student ID: " . $student->studentId . "\n";
    echo "Student Name: " . $student->getName() . "\n\n";

    echo "=== ADDING SCORES ===\n";

    var_dump($student->addScore("DCIT 201", 85.0));
    var_dump($student->addScore("DCIT 202", 76.0));
    var_dump($student->addScore("DCIT 203", 63.0));
    var_dump($student->addScore("DCIT 204", 48.0));

    echo "\n=== TESTING INVALID SCORE ===\n";
    var_dump($student->addScore("DCIT 205", 110.0));

    echo "\n===== TESTING DUPLICATE COURSE =====\n";
    var_dump($student->addScore("DCIT 201", 90.0));

    echo "\n===== TESTING INVALID COURSE CODE =====\n";
    var_dump($student->addScore("dcit 205", 80.0));

    echo "\n=== COURSE GRADES ===\n";

    echo "DCIT 201: " . $student->getScore("DCIT 201") . " - " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 202: " . $student->getScore("DCIT 202") . " - " . $student->getGrade("DCIT 202") . "\n";
    echo "DCIT 203: " . $student->getScore("DCIT 203") . " - " . $student->getGrade("DCIT 203") . "\n";
    echo "DCIT 204: " . $student->getScore("DCIT 204") . " - " . $student->getGrade("DCIT 204") . "\n";

    echo "DCIT 299: " . $student->getGrade("DCIT 299") . "\n";

    echo "\n===== ACADEMIC SUMMARY =====\n";
    echo "Number of courses: " . $student->getCourseCount() . "\n";
    echo "Average score: " . $student->getAverage() . "\n";

    echo "\n=== TESTING EMPTY NAME ===\n";

    try {
        $student->setName("   ");
    } catch (InvalidArgumentException $e) {
        echo "Error: " . $e->getMessage() . "\n";
    }

    echo "\n=== TESTING PRIVATE SCORES ===\n";

    try {
        var_dump($student->scores);
    } catch (Error $e) {
        echo "Error: Cannot access private scores from outside the class.\n";
    }

    echo "\n=== TESTING READONLY STUDENT ID ===\n";

    try {
        $student->studentId = "87654321";
    } catch (Error $e) {
        echo "Error: Cannot change readonly student ID.\n";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
