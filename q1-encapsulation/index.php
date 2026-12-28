<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('10456789', ' Naana Boadu ');
echo 'Name: "' . $student->getName() . '", ID: ' . $student->studentId . "\n";

function attempt(StudentRecord $r, string $code, float $score): void
{
    $outcome = $r->addScore($code, $score) ? 'OK' : 'NOT ADDED';
    echo "  addScore('$code', $score) => $outcome\n";
}

echo "\nGood scores:\n";
attempt($student, 'DCIT 201', 88);
attempt($student, 'DCIT 203', 71.5);
attempt($student, 'UGRC 110', 62);
attempt($student, 'MATH 121', 54.5);
attempt($student, 'STAT 111', 43);

echo "\nBad scores:\n";
attempt($student, 'DCIT 207', 100.5);
attempt($student, 'DCIT 207', -10);
attempt($student, 'UGRC 110', 70);
attempt($student, 'DCIT 2070', 70);
attempt($student, 'DCIT  207', 70);
attempt($student, 'dcit 207', 70);

echo "\nNumbers:\n";
echo '  Courses: ' . $student->getCourseCount() . "\n";
echo '  Average: ' . number_format($student->getAverage(), 2) . "\n";
foreach (['DCIT 201', 'DCIT 203', 'UGRC 110', 'MATH 121', 'STAT 111', 'CSCD 999'] as $course) {
    echo "  $course: score " . var_export($student->getScore($course), true)
        . ', grade ' . $student->getGrade($course) . "\n";
}
echo '  Empty record average: ' . number_format((new StudentRecord('20000005', 'Empty'))->getAverage(), 2) . "\n";

echo "\nMust fail:\n";
try {
    $student->setName("\n");
} catch (InvalidArgumentException $e) {
    echo '  Blank name -> ' . $e->getMessage() . "\n";
}
try {
    new StudentRecord('abcdefgh', 'Letters');
} catch (InvalidArgumentException $e) {
    echo '  ID of letters -> ' . $e->getMessage() . "\n";
}
try {
    echo count($student->scores);
} catch (Error $e) {
    echo '  Reading $scores -> ' . $e->getMessage() . "\n";
}
try {
    $student->studentId = '00000000';
} catch (Error $e) {
    echo '  Changing $studentId -> ' . $e->getMessage() . "\n";
}
