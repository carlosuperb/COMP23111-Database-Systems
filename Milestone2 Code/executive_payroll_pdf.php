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

// Fetch all results
$all_rows = [];
$total_payroll = 0;
while ($row = $result->fetch_assoc()) {
    $row['Salary'] = (float)$row['Salary'];
    $row['bonuses'] = isset($row['bonuses']) ? (float)$row['bonuses'] : 0;
    $row['incentives'] = isset($row['incentives']) ? (float)$row['incentives'] : 0;
    $row['allowance'] = isset($row['allowance']) ? (float)$row['allowance'] : 0;
    $row['rewardings'] = isset($row['rewardings']) ? (float)$row['rewardings'] : 0;
    $row['tax'] = isset($row['tax']) ? (float)$row['tax'] : 0;
    $row['medicalInsurance'] = isset($row['medicalInsurance']) ? (float)$row['medicalInsurance'] : 0;
    $row['pension'] = isset($row['pension']) ? (float)$row['pension'] : 0;
    $row['deductions'] = isset($row['deductions']) ? (float)$row['deductions'] : 0;
    $row['Total'] = isset($row['Total']) ? (float)$row['Total'] : 0;

    $all_rows[] = $row;
    $total_payroll += $row['Total'];
}
$average_payroll = count($all_rows) > 0 ? $total_payroll / count($all_rows) : 0;

// Add totals and averages to the result
$response = [
    'rows' => $all_rows,
    'total_payroll' => $total_payroll,
    'average_payroll' => $average_payroll,
];

// Return the data as JSON
header('Content-Type: application/json');
echo json_encode($response);

// Close connection
$conn->close();
?>