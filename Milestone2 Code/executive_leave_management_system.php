<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}
require_once 'database_connection.php';
// Construct sql statement to fetch the application data
$sql = "SELECT employee.Employee_ID AS ID, Employee_Name, Position,
        Department_Name, Leave_Type, Start_Date, End_Date,
        Remaining_Leave_Days, Explanation, Progress
        FROM employee
        LEFT JOIN department
        ON department.Department_ID = employee.Department_ID
        LEFT JOIN employee_leave
        ON employee_leave.Employee_ID = employee.Employee_ID
        HAVING Progress = 'Pending'
        ";
// Prepare sql statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();
// Close connection
$stmt->close();
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Fetch the form data
    $employeeId = isset($_POST['employee_id']) ? $_POST['employee_id'] : null;
    $totalDays = isset($_POST['total_days']) ? $_POST['total_days'] : null;
    $action = isset($_POST['action']) ? $_POST['action'] : null;

    // If action is "Approved" or "Rejected"
    if (in_array($action, ['Approved', 'Rejected'])) {
        // Update the progress value to the database
        $progress = $action;

        if ($progress === 'Approved') {
            // If approved, decrease remaining days
            $sql = "UPDATE employee_leave
                    SET Progress = ?, Remaining_Leave_Days = Remaining_Leave_Days - ?
                    WHERE Employee_ID = ? AND Progress = 'Pending'";
            
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("sii", $progress, $totalDays, $employeeId);
                $stmt->execute();
                $stmt->close();
            } else {
                die("Database error: " . $conn->error);
            }
        } elseif ($progress === 'Rejected') {
            // If rejected, only update the progress without affecting remaining days
            $sql = "UPDATE employee_leave
                    SET Progress = ?
                    WHERE Employee_ID = ? AND Progress = 'Pending'";

            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("si", $progress, $employeeId);
                $stmt->execute();
                $stmt->close();
            } else {
                die("Database error: " . $conn->error);
            }
        }

        // Close the database connection
        $conn->close();

        // Refresh the page to show updated results
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management System</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .export-buttons {
        margin-bottom: 15px;
    }
</style>
</head>
<body>
    <div class="container mt-4">
        <div class="container mt-5">
            <h1 class="text-center">Leave Management System</h1>
        </div>
        <!-- In Progress Leave Management Table -->
        <table class="table table-bordered">
            <!-- Attribute Title -->
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Leave Type</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Total Applied Days</th>
                    <th>Remaining Leave Days</th>
                    <th>Progress</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <!-- Show Leave Request Details -->
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <?php
                    $startDate = new DateTime($row['Start_Date']);
                    $endDate = new DateTime($row['End_Date']);
                    $totalDays = $endDate->diff($startDate)->days + 1;
                    ?>
                    <!-- Show Leave Request Details -->
                    <tr>
                        <td><?= htmlspecialchars($row['ID']) ?></td>
                        <td><?= htmlspecialchars($row['Employee_Name']) ?></td>
                        <td><?= htmlspecialchars($row['Position']) ?></td>
                        <td><?= htmlspecialchars($row['Department_Name']) ?></td>
                        <td><?= htmlspecialchars($row['Leave_Type']) ?></td>
                        <td><?= htmlspecialchars($row['Start_Date']) ?></td>
                        <td><?= htmlspecialchars($row['End_Date']) ?></td>
                        <td><?= htmlspecialchars($totalDays) ?></td>
                        <td><?= htmlspecialchars($row['Remaining_Leave_Days']) ?></td>
                        <td><?= htmlspecialchars($row['Progress']) ?></td>
                        <td>
                            <form method="POST" action="">
                                <input type="hidden" name="employee_id" value="<?= $row['ID'] ?>">
                                <input type="hidden" name="total_days" value="<?= $totalDays ?>">
                                <button type="submit" name="action" value="Approved" class="btn btn-success">Approve</button>
                                <button type="submit" name="action" value="Rejected" class="btn btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                    <!-- Single explanation row for corresponding employee -->
                    <tr>
                        <td colspan="11" class="text-left">
                            <strong>Explanation:</strong> 
                            <?php echo !empty($row['Explanation']) ? htmlspecialchars($row['Explanation']) : 'None'; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <!-- Export Absence Report -->       
        <div class="export-buttons">
            <a href="executive_absence_report.php" class="btn btn-success">Show Absence Report</a>
        </div>
        <!-- Back to Dashboard --> 
        <a href="executive_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</html>