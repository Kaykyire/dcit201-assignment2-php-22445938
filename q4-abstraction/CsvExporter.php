<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 4: Abstraction

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, $columns);
        rewind($stream);
        $output = stream_get_contents($stream);
        fclose($stream);

        return "REPORT: {$this->title}\n" . $output;
    }

    protected function formatRow(array $row): string
    {
        $stream = fopen('php://temp', 'r+');
        fputcsv($stream, array_values($row));
        rewind($stream);
        $output = stream_get_contents($stream);
        fclose($stream);

        return $output;
    }

    public function getFileExtension(): string
    {
        return "csv";
    }
}
