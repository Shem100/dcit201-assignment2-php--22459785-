<?php
// Name: Agyekum Michael Shem | Student ID: 22459785 | Question 1
declare(strict_types=1);

class StudentRecord
{
    // Course code => score. Private, so only this class can change it.
    private array $scores = [];
    private string $name;

    public function __construct(
        public readonly string $studentId,
        string $name
    ) {
        // \z means "the very end", so a trailing newline is not accepted
        if (!preg_match('/^[0-9]{8}\z/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }
        // $name is not promoted so that it goes through the same check as setName()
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
        if (!preg_match('/^[A-Z]{4} [0-9]{3}\z/', $courseCode)) {
            return false;
        }
        if ($score < 0 || $score > 100) {
            return false;
        }
        if (isset($this->scores[$courseCode])) {
            return false;
        }
        $this->scores[$courseCode] = $score;
        return true;
    }

    // Returns null when the course has not been added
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
        if ($this->getCourseCount() === 0) {
            return 0.0;
        }
        return round(array_sum($this->scores) / $this->getCourseCount(), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        // Checked from top to bottom; the first true condition wins
        return match (true) {
            $score === null => 'N/A',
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

