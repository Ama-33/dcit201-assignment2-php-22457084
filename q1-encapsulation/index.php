<?php
declare(strict_types=1);

// Name: AMA AWUKU-ASABRE
// Student ID: 22457084
// Question 1: Encapsulation

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name
    ) {
        if (!preg_match('/^[0-9]{8}$/', $studentId)) {
            throw new InvalidArgumentException(
                "Student ID must contain exactly 8 digits."
            );
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new InvalidArgumentException(
                "Student name cannot be empty."
            );
        }

        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(
        string $courseCode,
        float $score
    ): bool {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0 || $score > 100 || !is_finite($score)) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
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
        if (count($this->scores) === 0) {
            return 0.0;
        }

        $average = array_sum($this->scores) / count($this->scores);

        return round($average, 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return "N/A";
        }

        return match (true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            default => "F"
        };
    }
}


// TEST PROGRAM

$student = new StudentRecord("12345678", "Ama Mensah");

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;

echo PHP_EOL;

echo "Adding valid scores:" . PHP_EOL;

var_dump($student->addScore("DCIT 201", 85));
var_dump($student->addScore("MATH 123", 76));
var_dump($student->addScore("STAT 111", 68));

echo PHP_EOL;

echo "Testing invalid scores:" . PHP_EOL;

var_dump($student->addScore("DCIT 202", 110));
var_dump($student->addScore("DCIT 201", 90));
var_dump($student->addScore("dcit201", 75));

echo PHP_EOL;

echo "Course Count: " . $student->getCourseCount() . PHP_EOL;
echo "Average: " . $student->getAverage() . PHP_EOL;

echo PHP_EOL;

echo "Grades:" . PHP_EOL;

echo "DCIT 201: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "MATH 123: " . $student->getGrade("MATH 123") . PHP_EOL;
echo "STAT 111: " . $student->getGrade("STAT 111") . PHP_EOL;
echo "DCIT 203: " . $student->getGrade("DCIT 203") . PHP_EOL;

echo PHP_EOL;

echo "Testing empty name:" . PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;

echo "Testing private scores:" . PHP_EOL;

try {
    $student->scores;
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;

echo "Testing readonly student ID:" . PHP_EOL;

try {
    $student->studentId = "87654321";
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}

echo PHP_EOL;

echo "Testing invalid student ID:" . PHP_EOL;

try {
    $invalidStudent = new StudentRecord("123", "Test Student");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}