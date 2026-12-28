<?php
declare(strict_types=1);

// Name: AMA AWUKU-ASABRE
// Student ID: 22457084
// Question 4: Abstraction

// EXPORTABLE INTERFACE

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}


// TIMESTAMPABLE TRAIT

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}


// ABSTRACT REPORT EXPORTER CLASS

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "Records: " . $count . " | " .
            $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }

        $columns = array_keys($rows[0]);

        $output = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $output .= $this->formatRow($row);
        }

        $output .= $this->formatFooter(count($rows));

        return $output;
    }
}


// CSV EXPORTER CLASS

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . PHP_EOL;
    }

    protected function formatRow(array $row): string
    {
        return implode(",", $row) . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}


// MARKDOWN EXPORTER CLASS

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $header = "# " . $this->title . PHP_EOL . PHP_EOL;

        $header .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;

        $header .= "| " .
            implode(" | ", array_fill(0, count($columns), "---")) .
            " |" . PHP_EOL;

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return "| " . implode(" | ", $row) . " |" . PHP_EOL;
    }

    public function getFileExtension(): string
    {
        return "md";
    }
}


// SAVE REPORT FUNCTION

function saveReport(
    Exportable $e,
    array $rows,
    string $basename
): string {
    $folder = __DIR__ . "/output";

    if (!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    $path = $folder . "/" .
        $basename . "." . $e->getFileExtension();

    file_put_contents($path, $e->export($rows));

    return "output/" . $basename . "." .
        $e->getFileExtension();
}


// TEST PROGRAM

$rows = [
    [
        "Student ID" => "22457084",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "12345678",
        "Course" => "DCIT 201",
        "Score" => 76
    ],
    [
        "Student ID" => "87654321",
        "Course" => "DCIT 201",
        "Score" => 68
    ]
];

$csv = new CsvExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

$markdown = new MarkdownExporter(
    "DCIT 201 Lab Scores",
    "2026-12-28"
);

echo "CSV REPORT" . PHP_EOL;

echo $csv->export($rows) . PHP_EOL;

echo PHP_EOL;

echo "MARKDOWN REPORT" . PHP_EOL;

echo $markdown->export($rows) . PHP_EOL;

echo PHP_EOL;

echo "SAVING REPORTS" . PHP_EOL;

echo saveReport($csv, $rows, "lab_scores") . PHP_EOL;

echo saveReport($markdown, $rows, "lab_scores") . PHP_EOL;

echo PHP_EOL;

echo "ABSTRACT CLASS TEST" . PHP_EOL;

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-28"
    );
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}