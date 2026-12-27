<?php
//Daniel Hans-Jorie-22474989
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must contain exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty.');
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^DCIT \d{3}$/', $courseCode)
            || $score < 0
            || $score > 100
            || array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);
        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }
}

$record = new StudentRecord('12345678', 'Ama Mensah');
echo 'Student: ' . $record->getName() . ' (' . $record->studentId . ')' . PHP_EOL;
echo 'DCIT 201 added: ' . ($record->addScore('DCIT 201', 82.5) ? 'yes' : 'no') . PHP_EOL;
echo 'DCIT 202 added: ' . ($record->addScore('DCIT 202', 74.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Score above 100 accepted: ' . ($record->addScore('DCIT 203', 105.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Duplicate course accepted: ' . ($record->addScore('DCIT 201', 90.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Bad course code accepted: ' . ($record->addScore('dcit 204', 60.0) ? 'yes' : 'no') . PHP_EOL;
echo 'Average: ' . number_format($record->getAverage(), 2) . PHP_EOL;
echo 'DCIT 201 grade: ' . $record->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 202 grade: ' . $record->getGrade('DCIT 202') . PHP_EOL;
echo 'DCIT 299 grade: ' . $record->getGrade('DCIT 299') . PHP_EOL;

try {
    $record->setName('   ');
} catch (InvalidArgumentException $exception) {
    echo 'Empty name rejected: ' . $exception->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $error) {
    echo 'Private scores inaccessible: ' . $error->getMessage() . PHP_EOL;
}

try {
    $record->studentId = '87654321';
} catch (Error $error) {
    echo 'Readonly student ID unchanged: ' . $error->getMessage() . PHP_EOL;
}
