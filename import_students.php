<?php
require 'vendor/autoload.php';
include 'db.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['import']) && isset($_FILES['excel_file'])) {
    $file = $_FILES['excel_file']['tmp_name'];

    $spreadsheet = IOFactory::load($file);
    $sheet = $spreadsheet->getActiveSheet();
    $rows = $sheet->toArray();

    $skipped_rows = [];
    $valid_races = ['Malay', 'Chinese', 'Indian', 'Others'];

    for ($i = 1; $i < count($rows); $i++) {
        $name = $conn->real_escape_string($rows[$i][0]);
        $gender = $conn->real_escape_string($rows[$i][1]);
        $race = $conn->real_escape_string($rows[$i][2]);

        if ($name && $gender && in_array($race, $valid_races)) {
            $conn->query("INSERT INTO students (name, gender, race) VALUES ('$name', '$gender', '$race')");
        } else {
            $skipped_rows[] = $i + 1; // Excel rows are 1-based
        }
    }

    $skipped = implode(',', $skipped_rows);
    header("Location: students.php?import=success&skipped=$skipped");
    exit();
}
?>
