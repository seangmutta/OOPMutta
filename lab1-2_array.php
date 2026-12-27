<?php
// មុខងារកំណត់និទ្ទេស
function getGrade(float $score): string
{
    if ($score >= 90) {
        return "A";
    } elseif ($score >= 80) {
        return "B";
    } elseif ($score >= 70) {
        return "C";
    } elseif ($score >= 60) {
        return "D";
    } elseif ($score >= 50) {
        return "E";
    }

    return "F";
}

// មុខងារបង្ហាញព័ត៌មាននិស្សិត
function displayStudent(array $student): void
{
    echo "Student ID: " . $student["id"] . PHP_EOL;
    echo "Name: " . $student["name"] . PHP_EOL;
    echo "Score: " . $student["score"] . PHP_EOL;
    echo "Grade: " . getGrade($student["score"]) . PHP_EOL;
}

// ទិន្នន័យនិស្សិត
$student = [
    "id" => "ST001",
    "name" => "Dara",
    "score" => 85
];

// ហៅ Function
displayStudent($student);