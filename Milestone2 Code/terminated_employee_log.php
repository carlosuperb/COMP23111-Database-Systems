<?php
session_start();
require_once 'database_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Delete employee logs over three years
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_old_logs'])) {
    $threeYearsAgo = date('Y-m-d', strtotime('-3 years'));

    // Delete employee logs over three years
    $sql = "DELETE FROM terminated_employee_log WHERE Termination_Date < ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $threeYearsAgo);

    // Output message
    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            $message = "Expired employee logs deleted successfully.";
        } else {
            $message = "No employee logs older than 3 years to delete.";
        }
    } else {
        $message = "Error occurred while deleting expired logs.";
    }

    $stmt->close();
}

// Retrieve all terminated employees
$sql = "SELECT * FROM terminated_employee_log ORDER BY Termination_Date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terminated Employee Log</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Alert message to confirm deletion -->
    <script>
        function confirmDelete() {
            return confirm("Are you sure you want to delete employee logs older than 3 years?");
        }
    </script>
</head>
<body>
    <div class="container mt-5">
        <!-- Title and button container -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <!-- Title -->
            <h2 class="mb-0">Terminated Employee Log</h2>
            <!-- Button to delete employee logs that more than three years -->
            <form method="POST" onsubmit="return confirmDelete();" style="margin: 0;">
                <button type="submit" name="delete_old_logs" class="btn btn-danger">
                    GDPR Employee Logs Delete
                </button>
            </form>
        </div>

        <!-- Show delete operation message -->
        <?php if (isset($message)): ?>
            <div class="alert alert-info alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($message); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>

        <table class="table table-bordered">
            <!-- Main Column Name -->
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Office</th>
                    <th>Salary</th>
                    <th>Email</th>
                    <th>Date of Birth</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <!-- Data in the Column -->
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <!-- Main Columns with Collapse -->
                        <tr>
                            <td><?php echo htmlspecialchars($row['Employee_ID']); ?></td>
                            <td><?php echo htmlspecialchars($row['Employee_Name']); ?></td>
                            <td><?php echo htmlspecialchars($row['Position']); ?></td>
                            <td><?php echo htmlspecialchars($row['Department']); ?></td>
                            <td><?php echo htmlspecialchars($row['Office']); ?></td>
                            <td><?php echo htmlspecialchars($row['Salary']); ?></td>
                            <td><?php echo htmlspecialchars($row['Email']); ?></td>
                            <td><?php echo htmlspecialchars($row['Date_of_Birth']); ?></td>
                            <td>
                                <button class="btn btn-info" data-toggle="collapse" data-target="#details-<?php echo $row['Employee_ID']; ?>">
                                    View Details
                                </button>
                            </td>
                        </tr>
                        <!-- Show Other Columns -->
                        <tr id="details-<?php echo $row['Employee_ID']; ?>" class="collapse">
                            <td colspan="9">
                                <strong>Home Address:</strong> <?php echo htmlspecialchars($row['Home_Address']); ?><br>
                                <strong>Hired Date:</strong> <?php echo htmlspecialchars($row['Hired_Date']); ?><br>
                                <strong>Contract Type:</strong> <?php echo htmlspecialchars($row['Contract_Type']); ?><br>
                                <strong>National Insurance Number:</strong> <?php echo htmlspecialchars($row['National_Insurance_Number']); ?><br>
                                <strong>Emergency Name:</strong> <?php echo htmlspecialchars($row['Emergency_Name']); ?><br>
                                <strong>Emergency Relationship:</strong> <?php echo htmlspecialchars($row['Emergency_Relationship']); ?><br>
                                <strong>Emergency Phone:</strong> <?php echo htmlspecialchars($row['Emergency_Phone_Number']); ?><br>
                                <strong>Termination Date:</strong> <?php echo htmlspecialchars($row['Termination_Date']); ?><br>
                                <strong>Deleted By ID:</strong> <?php echo htmlspecialchars($row['Deleted_By']); ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center">No records found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="executive_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>

<?php
$conn->close();
?>
