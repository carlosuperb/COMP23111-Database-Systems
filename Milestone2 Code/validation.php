<?php
require_once 'database_connection.php';

// Get email and password from POST request
$email = $_POST['email'];
$password = $_POST['password'];

// Query to find user by email
$sql = "SELECT * FROM employee WHERE Email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Check if user exists
if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();

    // Generate the hash from the user-provided password using stored hash as salt
    $generatedHash = crypt($password, $user['password']);

    // Verify password
    if ($generatedHash == $user['password']) {
        // Set session to indicate user is logged in
        $_SESSION['logged_in'] = true;
        $_SESSION['Employee_ID'] = $user['Employee_ID'];
        // Delete the password data once verification pass
        unset($_POST['password']);

        // Executive List
        $executive_positions = ['CEO', 'COO', 'CFO', 'CMO', 'CTO', 'PA'];

        // Check role and redirect accordingly
        if (in_array($user['Position'], $executive_positions)) {
            header("Location: executive_dashboard.php");
        } else {
            header("Location: employee_dashboard.php");
            echo "Employee Login";
        }
        exit(); // Ensure no further code is executed after redirect
    }
}

// If email or password is incorrect
echo "<script>alert('Invalid login credentials.');</script>";
echo "<script>window.location.href='login.php';</script>";

// Close connection
$conn->close();
?>
