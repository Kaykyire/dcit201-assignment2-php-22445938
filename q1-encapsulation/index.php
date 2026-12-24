<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 1: Encapsulation

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n\n";

$student = new StudentRecord("22445938", "Owiredu Gabriel");

echo "Student Name: " . $student->getName() . "\n";
echo "Student ID: " . $student->studentId . "\n\n";

echo "ADDING SCORES\n";

echo "DCIT 201: ";
var_export($student->addScore("DCIT 201", 85.0));
echo "\n";

echo "STAT 201: ";
var_export($student->addScore("STAT 201", 78.0));
echo "\n";

echo "MATH 201: ";
var_export($student->addScore("MATH 201", 67.0));
echo "\n";

echo "\nTESTING INVALID SCORES\n";

echo "Score above 100: ";
var_export($student->addScore("DCIT 202", 105.0));
echo "\n";

echo "Duplicate course: ";
var_export($student->addScore("DCIT 201", 90.0));
echo "\n";

echo "Bad course code: ";
var_export($student->addScore("dcit201", 80.0));
echo "\n";

echo "\nACADEMIC SUMMARY\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";
echo "Average score: " . $student->getAverage() . "\n";

echo "\nGRADES\n";

echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
echo "STAT 201: " . $student->getGrade("STAT 201") . "\n";
echo "MATH 201: " . $student->getGrade("MATH 201") . "\n";
echo "DCIT 299: " . $student->getGrade("DCIT 299") . "\n";

echo "\nTESTING EMPTY NAME\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . "\n";
}

echo "\nTESTING PRIVATE SCORES\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Caught: Cannot access private scores property.\n";
}

echo "\nTESTING READONLY STUDENT ID\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Caught: Cannot modify readonly student ID.\n";
}

echo "\nFINAL STUDENT DETAILS\n";
echo "Name: " . $student->getName() . "\n";
echo "ID: " . $student->studentId . "\n";
