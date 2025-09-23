<?php
session_start();
require_once 'database_connection.php';
require_once 'payroll_functions.php';

// Fetch the choosen filter
$selected_department = isset($_GET['department']) ? $_GET['department'] : '';
$selected_position = isset($_GET['position']) ? $_GET['position'] : '';
$selected_range = isset($_GET['range']) ? $_GET['range'] : '';
$selected_time_period = isset($_GET['time_period']) ? $_GET['time_period'] : '';

$result = fetchPayrollData($conn, $selected_department, $selected_position, $selected_range);

// Set the name of the csv file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=payroll_report.csv');

// Open the stream
$output = fopen('php://output', 'w');

// Fetch all results to calculate totals and averages
$all_rows = [];
$total_payroll = 0;
while ($row = $result->fetch_assoc()) {
    $all_rows[] = $row;
    $total_payroll += $row['Total'];
}
$average_payroll = count($all_rows) > 0 ? $total_payroll / count($all_rows) : 0;

// Set the title of each column
fputcsv($output, [
    'Employee ID', 'Employee Name', 'Department', 'Position', 'Salary',
    'Bonuses', 'Incentives', 'Allowance', 'Rewardings', 
    'Tax', 'Medical Insurance', 'Pension', 'Deductions', 'Total',
    'Total Payroll', 'Average Payroll'
]);

// Write in data
$is_first_row = true;
foreach ($all_rows as $row) {
    fputcsv($output, [
        $row['Employee_ID'], 
        $row['Employee_Name'], 
        $row['Department'], 
        $row['Position'], 
        number_format($row['Salary'], 2),
        number_format($row['bonuses'], 2),
        number_format($row['incentives'], 2),
        number_format($row['allowance'], 2),
        number_format($row['rewardings'], 2),
        number_format($row['tax'], 2),
        number_format($row['medicalInsurance'], 2),
        number_format($row['pension'], 2),
        number_format($row['deductions'], 2),
        number_format($row['Total'], 2),
        $is_first_row ? number_format($total_payroll, 2) : '', // Only display Total Payroll in the first row
        $is_first_row ? number_format($average_payroll, 2) : '' // Only display Average Payroll in the first row
    ]);
    $is_first_row = false; // Set to false after the first row
}

// Close connection
fclose($output);
$stmt->close();
$conn->close();
?>
