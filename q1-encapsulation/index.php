<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 1
declare(strict_types=1);

require_once 'StudentRecord.php';

try {
    // Create a record
    $record = new StudentRecord("22455820", "Bondam Christopher");

    echo "===== TESTING STUDENT RECORD =====\n\n";

    // Test valid scores
    echo "Adding valid scores:\n";
    var_dump($record->addScore("DCIT 201", 85));
    var_dump($record->addScore("DCIT 202", 92));
    var_dump($record->addScore("COSC 101", 78));

    // Test invalid inputs
    echo "\nTesting invalid inputs:\n";
    echo "Score > 100: " . var_export($record->addScore("MATH 101", 105), true) . "\n";
    echo "Duplicate course: " . var_export($record->addScore("DCIT 201", 90), true) . "\n";
    echo "Bad format: " . var_export($record->addScore("BAD", 75), true) . "\n";

    // Get info
    echo "\nStudent Info:\n";
    echo "ID: " . $record->studentId . "\n";
    echo "Name: " . $record->getName() . "\n";
    echo "Course count: " . $record->getCourseCount() . "\n";
    echo "Average: " . $record->getAverage() . "\n";

    // Grades
    echo "\nGrades:\n";
    echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
    echo "DCIT 202: " . $record->getGrade("DCIT 202") . "\n";
    echo "COSC 101: " . $record->getGrade("COSC 101") . "\n";
    echo "MISSING: " . $record->getGrade("MISSING") . "\n";

    // Test exceptions
    echo "\n===== TESTING EXCEPTIONS =====\n";

} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

// Test bad student ID
try {
    $bad = new StudentRecord("123", "Test");
} catch (InvalidArgumentException $e) {
    echo "Bad ID caught: " . $e->getMessage() . "\n";
}

// Test empty name
try {
    $record->setName("");
} catch (InvalidArgumentException $e) {
    echo "Empty name caught: " . $e->getMessage() . "\n";
}

// Test that $scores is private
try {
    echo $record->scores;
} catch (Error $e) {
    echo "Private access blocked: " . get_class($e) . "\n";
}

// Test that $studentId is readonly
try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Readonly blocked: " . get_class($e) . "\n";
}

echo "\nDone!\n";
?>
