<?php
session_start();
require_once 'database_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Search Promotion History
$sql = "SELECT p.EMPLOYEE_ID, e.EMPLOYEE_NAME, p.PROMOTION_DATE, p.OLD_POSITION, p.NEW_POSITION, p.OLD_SALARY, p.NEW_SALARY
        FROM promotion_history p
        JOIN employee e ON p.EMPLOYEE_ID = e.EMPLOYEE_ID
        ORDER BY p.PROMOTION_DATE DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Promotion History</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Promotion History</h2>
    <table class="table table-bordered">
        <thead>
            <!-- Column Name -->
            <tr>
                <th>Employee ID</th>
                <th>Name</th>
                <th>Promotion Date</th>
                <th>Old Position</th>
                <th>New Position</th>
                <th>Old Salary</th>
                <th>New Salary</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>{$row['EMPLOYEE_ID']}</td>
                            <td>{$row['EMPLOYEE_NAME']}</td>
                            <td>{$row['PROMOTION_DATE']}</td>
                            <td>{$row['OLD_POSITION']}</td>
                            <td>{$row['NEW_POSITION']}</td>
                            <td>{$row['OLD_SALARY']}</td>
                            <td>{$row['NEW_SALARY']}</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No promotion history found</td></tr>";
            }
            ?>
        </tbody>
    </table>
    <a href="executive_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</div>
</body>
</html>

<?php
$conn->close();
?>
