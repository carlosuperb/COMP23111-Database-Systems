<?php
session_start();
require_once 'database_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Retrieve data from 'new_employee_log'
$sql = "SELECT Log_ID, Employee_ID, Employee_Name, Position, Department, 
        Office, Email, Hired_Date, Contract_Type, Created_At 
        FROM new_employee_log 
        ORDER BY Created_At DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Employee Log</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h2>New Employee Log</h2>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Log ID</th>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Office</th>
                    <th>Email</th>
                    <th>Hired Date</th>
                    <th>Contract Type</th>
                    <th>Created At</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Log_ID']); ?></td>
                            <td><?php echo htmlspecialchars($row['Employee_ID']); ?></td>
                            <td><?php echo htmlspecialchars($row['Employee_Name']); ?></td>
                            <td><?php echo htmlspecialchars($row['Position']); ?></td>
                            <td><?php echo htmlspecialchars($row['Department']); ?></td>
                            <td><?php echo htmlspecialchars($row['Office']); ?></td>
                            <td><?php echo htmlspecialchars($row['Email']); ?></td>
                            <td><?php echo htmlspecialchars($row['Hired_Date']); ?></td>
                            <td><?php echo htmlspecialchars($row['Contract_Type']); ?></td>
                            <td><?php echo htmlspecialchars($row['Created_At']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10" class="text-center">No records found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="executive_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
</body>

</html>

<?php
$conn->close();
?>
