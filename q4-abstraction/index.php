<?php
declare(strict_types=1);

// Name: Owiredu Gabriel
// Student ID: 22445938
// Question 4: Abstraction

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $directory = __DIR__ . '/output';

    if (!is_dir($directory)) {
        mkdir($directory, 0777, true);
    }

    $filename = $directory . '/' . $basename . '.' .
        $exporter->getFileExtension();

    $result = file_put_contents($filename, $exporter->export($rows));

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filename;
}

echo "CAMPUS SHOP REPORT EXPORT SYSTEM\n\n";

$rows = [
    ["Product" => "Bread", "Category" => "Food", "Price" => 15.00],
    ["Product" => "Milk", "Category" => "Food", "Price" => 20.00],
    ["Product" => "Headphones", "Category" => "Electronics", "Price" => 150.00]
];

$csv = new CsvExporter("Campus Shop Inventory", "2026-12-24");
$markdown = new MarkdownExporter("Campus Shop Inventory", "2026-12-24");

echo "CSV REPORT\n";
echo $csv->export($rows) . "\n";

echo "\nMARKDOWN REPORT\n";
echo $markdown->export($rows) . "\n";

echo "\nSAVING REPORTS\n";
echo "CSV saved to: " . saveReport($csv, $rows, "inventory-report") . "\n";
echo "Markdown saved to: " . saveReport($markdown, $rows, "inventory-report") . "\n";

echo "\nABSTRACT CLASS TEST\n";

try {
    new ReportExporter("Test Report", "2026-12-24");
} catch (Error $e) {
    echo "Caught: Cannot instantiate an abstract class.\n";
}
