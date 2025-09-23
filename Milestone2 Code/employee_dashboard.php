<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}

require_once 'database_connection.php';

// Get the current log in ID
$current_user_id = $_SESSION['Employee_ID'];
$sql = "SELECT employee.Employee_ID AS ID, Employee_Name, Position, Department_Name, Office_Name,
        Salary, Email, Date_of_Birth, Home_Address, Hired_Date, Contract_Type, National_Insurance_Number,
        Emergency_Name, Relationship, Phone_Number
        FROM employee
        LEFT JOIN department
        ON department.Department_ID = employee.Department_ID
        LEFT JOIN office
        ON office.Office_ID = employee.Office_ID
        LEFT JOIN emergency_contact
        ON emergency_contact.Employee_ID = employee.Employee_ID
        HAVING employee.Employee_ID = ?";
// Prepare sql statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
// Bind parameters
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
// Close connection
$stmt->close();
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
                background-color: lightgrey;
            }
        table {
            background-color: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <span class="navbar-brand">Employee Dashboard</span>
            <div class="ml-auto">
                <a href="employee_leave_status.php" class="btn btn-outline-primary">Leave Application Status</a>
                <a href="employee_leave_apply.php" class="btn btn-outline-primary">Apply for Leave</a>
                <a href="logout.php" class="btn btn-outline-danger">Sign Out</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <!-- Display the success message if available -->
        <?php
            if (isset($_GET['message'])) {
                echo "<div class='alert alert-success alert-dismissible fade show' role='alert'>" .
                     htmlspecialchars($_GET['message']) .
                     "<button type='button' class='close' data-dismiss='alert' aria-label='Close'>" .
                     "<span aria-hidden='true'>&times;</span>" .
                     "</button></div>";
        }
        ?>
        <h2 class="text-center">Your Profile</h2>
        <!-- Profile Table -->
        <table class="table table-bordered table-hover mt-4">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td><?php echo htmlspecialchars($row['ID']); ?></td>
                </tr>
                <tr>
                    <th>Name</th>
                    <td><?php echo htmlspecialchars($row['Employee_Name']); ?></td>
                </tr>
                <tr>
                    <th>Position</th>
                    <td><?php echo htmlspecialchars($row['Position']); ?></td>
                </tr>
                <tr>
                    <th>Department</th>
                    <td><?php echo htmlspecialchars($row['Department_Name']); ?></td>
                </tr>
                <tr>
                    <th>Office</th>
                    <td><?php echo htmlspecialchars($row['Office_Name']); ?></td>
                </tr>
                <tr>
                    <th>Salary</th>
                    <td><?php echo "£" . number_format($row['Salary'], 2); ?></td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td><?php echo htmlspecialchars($row['Email']); ?></td>
                </tr>
                <tr>
                    <th>Date of Birth</th>
                    <td><?php echo htmlspecialchars($row['Date_of_Birth']); ?></td>
                </tr>
                <tr>
                    <th>Home Address</th>
                    <td><?php echo htmlspecialchars($row['Home_Address']); ?></td>
                </tr>
                <tr>
                    <th>Hired Date</th>
                    <td><?php echo htmlspecialchars($row['Hired_Date']); ?></td>
                </tr>
                <tr>
                    <th>Contract Type</th>
                    <td><?php echo htmlspecialchars($row['Contract_Type']); ?></td>
                </tr>
                <tr>
                    <th>National Insurance Number</th>
                    <td><?php echo htmlspecialchars($row['National_Insurance_Number']); ?></td>
                </tr>
                <tr>
                    <th>Emergency Name</th>
                    <td><?php echo htmlspecialchars($row['Emergency_Name']); ?></td>
                </tr>
                <tr>
                    <th>Emergency Relationship</th>
                    <td><?php echo htmlspecialchars($row['Relationship']); ?></td>
                </tr>
                <tr>
                    <th>Emergency Phone</th>
                    <td><?php echo htmlspecialchars($row['Phone_Number']); ?></td>
                </tr>
            </tbody>
        </table>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
