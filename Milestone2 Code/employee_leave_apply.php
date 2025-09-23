<?php
session_start();
require_once 'database_connection.php';
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}
// Get the current log in ID
$current_user_id = $_SESSION['Employee_ID'];
$sql = "SELECT employee.Employee_ID AS ID, Remaining_Leave_Days
        FROM employee
        LEFT JOIN employee_leave
        ON employee.Employee_ID = employee_leave.Employee_ID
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
?>


<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the form data
    $employee_id = $_SESSION['Employee_ID'];
    $leave_type = $_POST['leave_type'];
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];
    $explanation = $_POST['explanation'];

    // Prepare sql statement
    $sql = "UPDATE employee_leave 
            SET Leave_Type = ?, 
                Start_Date = ?, 
                End_Date = ?, 
                Explanation = ?, 
                Progress = ? 
            WHERE Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    // Bind parameters and set progress to 'Pending'
    $progress = 'Pending';
    $stmt->bind_param("sssssi", $leave_type, $start_date, $end_date, $explanation, $progress, $employee_id);

    // Execute query
    if ($stmt->execute()) {
        header("Location: employee_dashboard.php?message=Your leave request has been submitted successfully!");
        exit;
    } else {
        die("Error submitting leave request: " . $stmt->error);
    }

    // Close connection
    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apply for Leave</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
                background-color: lightgrey;
            }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center">Apply for Leave</h1>

        <!-- Show remaining days -->
        <div class="info-text text-center">
            <p>Employee ID: <strong><?php echo htmlspecialchars($row['ID']); ?></strong></p>
            <p>Remaining Leave Days: <strong><?php echo htmlspecialchars($row['Remaining_Leave_Days']); ?></strong></p>
        </div>

        <form method="POST" action="">
            <!-- Leave Type Options -->
            <div class="form-group">
                <label for="leave_type">Leave Type</label>
                <select class="form-control" id="leave_type" name="leave_type" required>
                    <option value="Annual Leave">Annually Leave</option>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Personal Leave">Personal Leave</option>
                </select>
            </div>

            <!-- Start Time -->
            <div class="form-group">
                <label for="start_date">Start Date</label>
                <input type="date" class="form-control" id="start_date" name="start_date" required>
            </div>

            <!-- End Time -->
            <div class="form-group">
                <label for="end_date">End Date</label>
                <input type="date" class="form-control" id="end_date" name="end_date" required>
            </div>

            <!-- Explanation Textbox -->
            <div class="form-group">
                <label for="explanation">Explanation (Optional)</label>
                <textarea class="form-control" id="explanation" name="explanation" rows="4" maxlength="500" placeholder="Enter your reason here (max 500 characters)"></textarea>
                <small class="form-text text-muted">You can enter up to 500 characters.</small>
            </div>

            <!-- Submit Button -->
            <div style="margin-bottom: 20px;">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </form>

        <!-- Back to Dashboard -->
        <a href="employee_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</body>

<!-- Legal form check -->
<script>
    const remainingDays = <?php echo json_encode($row['Remaining_Leave_Days']); ?>;
    document.querySelector("form").addEventListener("submit", function (e) {
        // Get the data from the form      
        const startDateInput = document.getElementById("start_date").value;
        const endDateInput = document.getElementById("end_date").value;

        if (!startDateInput || !endDateInput) {
            alert("Please select both start and end date.");
            e.preventDefault();
            return;
        }

        const startDate = new Date(startDateInput);
        const endDate = new Date(endDateInput);
        const appliedDays = (endDate - startDate) / (1000 * 60 * 60 * 24);
        const today = new Date();

        // The start date should equal or later than today
        today.setHours(0, 0, 0, 0); // Compare date only
        if (startDate < today) {
            alert("Start date must be today or a future date.");
            e.preventDefault();
            return;
        }

        // Check the validation of date
        if (startDate > endDate) {
            alert("End date must be later than or equal to the start date.");
            e.preventDefault();
            return;
        }

        // Check the remaining days
        if (remainingDays <= 0) {
            alert(`You don't have any remaining leave days.`);
            e.preventDefault();
            return;
        }
        if (appliedDays > remainingDays) {
            alert(`You only have ${remainingDays} remaining leave days, but you applied for ${appliedDays} days.`);
            e.preventDefault();
            return;
        }
    });
</script>
</html>