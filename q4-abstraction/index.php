<?php
// Name: Bondam Christopher Kweku | ID: 22455820 | Question 4
declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['student_id' => '22455820', 'name' => 'Ama Mensah', 'lab1' => 85, 'lab2' => 90],
    ['student_id' => '22455821', 'name' => 'Kofi Asante', 'lab1' => 72, 'lab2' => 68],
    ['student_id' => '22455822', 'name' => 'Akosua Boateng', 'lab1' => 91, 'lab2' => 88],
];

$csv = new CsvExporter('Lab Scores', '2026-12-28');
$md = new MarkdownExporter('Lab Scores', '2026-12-28');

echo "===== CSV =====\n" . $csv->export($rows);
echo "\n===== MARKDOWN =====\n" . $md->export($rows);

echo "\n===== SAVING FILES =====\n";
echo 'Saved: ' . saveReport($csv, $rows, 'lab-scores') . "\n";
echo 'Saved: ' . saveReport($md, $rows, 'lab-scores') . "\n";

echo "\n===== ABSTRACT CLASS =====\n";
try {
    $bad = new ReportExporter('x', '2026-12-28');
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . "\n";
}
