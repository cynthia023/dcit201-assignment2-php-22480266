<?php
// Name: Asante Cynthia | Student ID: 22480266 | Question 1
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (preg_match('/^[0-9]{8}$/D', $studentId) !== 1) {
            throw new InvalidArgumentException('Student ID has to be 8 digits');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Name may not be empty');
        }
        $this->name = trim($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        $badCode = preg_match('/^[A-Z]{4} [0-9]{3}$/D', $courseCode) !== 1;
        $badScore = $score < 0 || $score > 100;
        $duplicate = isset($this->scores[$courseCode]);

        if ($badCode || $badScore || $duplicate) {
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
        $n = count($this->scores);

        return $n > 0 ? round(array_sum($this->scores) / $n, 2) : 0.0;
    }

    public function getGrade(string $courseCode): string
    {
        $s = $this->getScore($courseCode);

        return match (true) {
            $s === null => 'N/A',
            $s >= 80 => 'A',
            $s >= 75 => 'B+',
            $s >= 70 => 'B',
            $s >= 65 => 'C+',
            $s >= 60 => 'C',
            $s >= 55 => 'D+',
            $s >= 50 => 'D',
            $s >= 45 => 'E',
            default => 'F',
        };
    }
}
