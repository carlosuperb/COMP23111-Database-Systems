<?php
session_start();
require_once 'database_connection.php';
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Get the current log in ID
$current_user_id = $_SESSION['Employee_ID'];
$sql = "SELECT Employee_ID AS ID, Leave_Type, Start_Date, End_Date, Explanation, Progress 
        FROM employee_leave
        WHERE Employee_ID = ?";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL error: " . $conn->error);
}
$stmt->bind_param("i", $current_user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Application Status</title>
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
        .pending {
            font-weight: bold;
            color: blue;
        }
        .approved {
            font-weight: bold;
            color: green;
        }
        .rejected {
            font-weight: bold;
            color: red;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Leave Application Status</h2>
        <!-- Profile Table -->
        <table class="table table-bordered table-hover mt-4">
            <tbody>
                <tr>
                    <th>ID</th>
                    <td><?php echo htmlspecialchars($row['ID']); ?></td>
                </tr>
                <tr>
                    <th>Leave Type</th>
                    <td><?php echo htmlspecialchars($row['Leave_Type']); ?></td>
                </tr>
                <tr>
                    <th>Start Date</th>
                    <td><?php echo htmlspecialchars($row['Start_Date']); ?></td>
                </tr>
                <tr>
                    <th>End Date</th>
                    <td><?php echo htmlspecialchars($row['End_Date']); ?></td>
                </tr>
                <tr>
                    <th>Explanation</th>
                    <td><?php echo htmlspecialchars($row['Explanation']); ?></td>
                </tr>
                <tr>
                    <th>Progress</th>
                    <td>
                        <?php 
                            $progress = htmlspecialchars($row['Progress']);
                            if ($progress === 'Pending') {
                                echo '<span class="pending">' . $progress . '</span>';
                            } elseif ($progress === 'Approved') {
                                echo '<span class="approved">' . $progress . '</span>';
                            } elseif ($progress === 'Rejected') {
                                echo '<span class="rejected">' . $progress . '</span>';
                            } else {
                                echo htmlspecialchars($progress);
                            }
                        ?>
                    </td>
                </tr>
            </tbody>
        </table>
        <!-- Back to Dashboard -->
        <a href="employee_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
</body>
</html>
