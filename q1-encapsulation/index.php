<?php
// Name: Agyekum Michael Shem | Student ID: 22459785 | Question 1
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'accepted' : 'rejected') . PHP_EOL;
}

$record = new StudentRecord('10123456', '  Ama Mensah  ');
echo "Record: {$record->studentId}, {$record->getName()}" . PHP_EOL;
echo 'Average with no scores: ' . $record->getAverage() . PHP_EOL;

show('Add DCIT 201 = 85', $record->addScore('DCIT 201', 85));
show('Add MATH 223 = 72.5', $record->addScore('MATH 223', 72.5));
show('Add UGRC 210 = 64', $record->addScore('UGRC 210', 64));
show('Add STAT 111 = 105', $record->addScore('STAT 111', 105));
show('Add DCIT 201 again', $record->addScore('DCIT 201', 90));
show('Add dcit201 (bad code)', $record->addScore('dcit201', 50));

echo 'Score for MATH 223: ' . $record->getScore('MATH 223') . PHP_EOL;
echo 'Courses: ' . $record->getCourseCount() . PHP_EOL;
echo 'Average: ' . $record->getAverage() . PHP_EOL;

foreach (['DCIT 201', 'MATH 223', 'UGRC 210', 'STAT 111'] as $code) {
    echo "Grade for $code: " . $record->getGrade($code) . PHP_EOL;
}

try {
    $record->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Empty name: ' . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('123', 'Kofi');
} catch (InvalidArgumentException $e) {
    echo 'Bad ID: ' . $e->getMessage() . PHP_EOL;
}

try {
    echo count($record->scores);
} catch (Error $e) {
    echo 'Outside access: ' . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '99999999';
} catch (Error $e) {
    echo 'Change ID: ' . $e->getMessage() . PHP_EOL;
}

