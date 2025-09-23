<?php
// Start session and include database connection
session_start();
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    // If the user is not logged in, redirect to the login page
    header("Location: login.php");
    exit;
}
require_once 'database_connection.php';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from the form
    $name = $_POST['name'];
    $position = $_POST['position'];
    $departmentName = $_POST['department_name'];
    $officeName = $_POST['office_name'];
    $salary = $_POST['salary'];
    $email = $_POST['email'];
    $dateOfBirth = $_POST['date_of_birth'];
    $address = $_POST['address'];
    $hiredDate = $_POST['hired_date'];
    $contractType = $_POST['contract_type'];
    $nationalInsurance = $_POST['national_insurance'];
    $emergencyName = $_POST['emergency_name'];
    $relationship = $_POST['relationship'];
    $phoneNumber = $_POST['phone_number'];

    // Insert new employee data
    $insertEmployeeSql = "INSERT INTO employee (Employee_Name, Position, Salary, Email, 
                          Date_of_Birth, Home_Address, Hired_Date, Contract_Type, 
                          National_Insurance_Number, Department_ID, Office_ID) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 
                          (SELECT Department_ID FROM department WHERE Department_Name = ?), 
                          (SELECT Office_ID FROM office WHERE Office_Name = ?))";
    $stmt = $conn->prepare($insertEmployeeSql);
    $stmt->bind_param("ssissssssss", $name, $position, $salary, $email, $dateOfBirth, $address, 
                       $hiredDate, $contractType, $nationalInsurance, 
                       $departmentName, $officeName);
    $stmt->execute();
    
    // Get the newly inserted employee's ID
    $newEmployeeId = $stmt->insert_id;

    // Insert emergency contact data if provided
    if (!empty($emergencyName) || !empty($relationship) || !empty($phoneNumber)) {
        $insertEmergencySql = "INSERT INTO emergency_contact (Employee_ID, Emergency_Name, 
                               Relationship, Phone_Number) VALUES (?, ?, ?, ?)";
        $emergencyStmt = $conn->prepare($insertEmergencySql);
        $emergencyStmt->bind_param("isss", $newEmployeeId, $emergencyName, $relationship, $phoneNumber);
        $emergencyStmt->execute();
        $emergencyStmt->close();
    }

    $stmt->close();

    // Insert the hisotry to new_employee_log
    $insertLogSql = "INSERT INTO new_employee_log (Employee_Id, Employee_Name, Position, 
                     Department, Office, Email, Hired_Date, Contract_Type)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $logStmt = $conn->prepare($insertLogSql);
    $logStmt->bind_param("isssssss", $newEmployeeId, $name, $position, $departmentName, $officeName, 
                          $email, $hiredDate, $contractType);
    $logStmt->execute();
    $logStmt->close();

    // Redirect back to the employee directory page
    header("Location: executive_dashboard.php?message=Employee Added Successfully");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Employee</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <span class="navbar-brand">Executive Dashboard</span>
            <div class="ml-auto">
                <a href="executive_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                <a href="logout.php" class="btn btn-outline-danger">Sign Out</a>
            </div>
        </div>
    </nav>

    <!-- Add New Employee Form -->
    <div class="container mt-5">
        <h2>Add New Employee</h2>
        <form method="POST" action="">
            <!-- Name -->
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <!-- Position Options -->
            <div class="form-group">
                <label for="position">Position</label>
                <select class="form-control" id="position" name="position" required>
                    <option value="CEO">CEO</option>
                    <option value="COO">COO</option>
                    <option value="CFO">CFO</option>
                    <option value="CMO">CMO</option>
                    <option value="CTO">CTO</option>
                    <option value="PA">PA</option>
                    <option value="Health & Safety Officer">Health & Safety Officer</option>
                    <option value="Factory Worker">Factory Worker</option>
                    <option value="Delivery Driver">Delivery Driver</option>
                    <option value="Accountant">Accountant</option>
                    <option value="Financial Analyst">Financial Analyst</option>
                    <option value="Brand Developer">Brand Developer</option>
                    <option value="Industry Researcher">Industry Researcher</option>
                    <option value="Product Designer">Product Designer</option>
                    <option value="Front End Developer">Front End Developer</option>
                    <option value="Back End Developer">Back End Developer</option>
                    <option value="Full Stack Developer">Full Stack Developer</option>
                    <option value="Junior Developer">Junior Developer</option>
                    <option value="Cyber Security">Cyber Security</option>
                </select>
            </div>
            <!-- Department Options -->
            <div class="form-group">
                <label for="department_name">Department</label>
                <select class="form-control" id="department_name" name="department_name" required>
                    <option value="Executive">Executive</option>
                    <option value="Operations">Operations</option>
                    <option value="Marketing">Marketing</option>
                    <option value="Technology">Technology</option>
                    <option value="Finance">Finance</option>
                </select>
            </div>
            <!-- Office Options -->
            <div class="form-group">
                <label for="office_name">Office</label>
                <select class="form-control" id="office_name" name="office_name" required>
                    <option value="England Central Distribution Centre">England Central Distribution Centre</option>
                    <option value="Scotland Distribution Centre">Scotland Distribution Centre</option>
                    <option value="Lewis Building">Lewis Building</option>
                    <option value="England North Distribution Centre">England North Distribution Centre</option>
                    <option value="Wales Distribution Centre">Wales Distribution Centre</option>
                    <option value="England South Distribution Centre">England South Distribution Centre</option>
                    <option value="Kilburn Building">Kilburn Building</option>
                    <option value="Northern Ireland Distribution Centre">Northern Ireland Distribution Centre</option>
                    <option value="Broadgate Tower">Broadgate Tower</option>
                </select>
            </div>
            <!-- Salary -->
            <div class="form-group">
                <label for="salary">Salary</label>
                <input type="number" class="form-control" id="salary" name="salary" required>
            </div>
            <!-- Email -->
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <!-- Date of Birth -->
            <div class="form-group">
                <label for="date_of_birth">Date of Birth</label>
                <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" required>
            </div>
            <!-- Home Address -->
            <div class="form-group">
                <label for="address">Home Address</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <!-- Hired Date -->
            <div class="form-group">
                <label for="hired_date">Hired Date</label>
                <input type="date" class="form-control" id="hired_date" name="hired_date" required>
            </div>
            <!-- Contract Type Options -->
            <div class="form-group">
                <label for="contract_type">Contract Type</label>
                <select class="form-control" id="contract_type" name="contract_type" required>
                    <option value="Full-Time">Full-Time</option>
                    <option value="Part-Time">Part-Time</option>
                    <option value="Freelance">Freelance</option>
                    <option value="Internship">Internship</option>
                </select>
            </div>
            <!-- National Insurance Number -->
            <div class="form-group">
                <label for="national_insurance">National Insurance Number</label>
                <input type="text" class="form-control" id="national_insurance" name="national_insurance" required>
            </div>
            <!-- Emergency Contact Information -->
            <div class="form-group">
                <label for="emergency_name">Emergency Contact Name</label>
                <input type="text" class="form-control" id="emergency_name" name="emergency_name">
            </div>
            <div class="form-group">
                <label for="relationship">Relationship</label>
                <input type="text" class="form-control" id="relationship" name="relationship">
            </div>
            <div class="form-group">
                <label for="phone_number">Emergency Phone Number</label>
                <input type="text" class="form-control" id="phone_number" name="phone_number">
            </div>
            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary">Add Employee</button>
        </form>
    </div>
</body>

</html>
