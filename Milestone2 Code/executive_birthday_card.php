<?php
session_start();
require_once 'database_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Get the current month
$currentMonth = date('m');
// Get current month name for the CSV file name
$currentMonthName = date('F');

// Check if export is requested
if (isset($_GET['export']) && $_GET['export'] === 'true') {
    // Set headers to download the file as CSV
    header('Content-Type: text/csv');
    header("Content-Disposition: attachment; filename=Employee_Birthday_{$currentMonthName}.csv");
    header('Pragma: no-cache');
    header('Expires: 0');

    // Open output stream
    $output = fopen('php://output', 'w');
    // Write the CSV headers
    fputcsv($output, ['Employee Name', 'Email']);

    // Fetch and write data
    $sql = "SELECT Employee_Name, Email 
            FROM employee 
            WHERE MONTH(Date_of_Birth) = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $currentMonth);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        fputcsv($output, [$row['Employee_Name'], $row['Email']]);
    }

    fclose($output);
    $stmt->close();
    $conn->close();
    exit; // Stop further execution for CSV output
}

// Search employees who have birthday in the current month
$sql = "SELECT Employee_ID, Employee_Name, Email, Date_of_Birth 
        FROM employee 
        WHERE MONTH(Date_of_Birth) = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $currentMonth);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Birthday Card</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center">
            <h2>Birthday Card List - Employees with Birthdays This Month</h2>
            <a href="?export=true" class="btn btn-success">Export CSV</a>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Date of Birth</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Employee_ID']); ?></td>
                            <td><?php echo htmlspecialchars($row['Employee_Name']); ?></td>
                            <td><?php echo htmlspecialchars($row['Date_of_Birth']); ?></td>
                            <td><?php echo htmlspecialchars($row['Email']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="4" class="text-center">No employees have birthdays this month.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="executive_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
