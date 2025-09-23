<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
session_start();
require_once 'database_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Check if an employee ID is provided
if (isset($_GET['id'])) {
    $employeeId = $_GET['id'];
    $deletedBy = $_SESSION['Employee_ID']; // Current log in ID
    
    // Fetch employee information
    $employeeSql = "SELECT e.Employee_ID, e.Employee_Name, e.Position, e.Department_ID, e.Office_ID, e.Salary, 
                           e.Email, e.Date_of_Birth, e.Home_Address, e.Hired_Date, e.Contract_Type, 
                           e.National_Insurance_Number, d.Department_Name, o.Office_Name
                    FROM employee e
                    LEFT JOIN department d ON e.Department_ID = d.Department_ID
                    LEFT JOIN office o ON e.Office_ID = o.Office_ID
                    WHERE e.Employee_ID = ?";
    $stmt = $conn->prepare($employeeSql);
    $stmt->bind_param("i", $employeeId);
    $stmt->execute();
    $employeeResult = $stmt->get_result();
    $employee = $employeeResult->fetch_assoc();

    // Fetch emergency contact information
    $emergencySql = "SELECT Emergency_Name, Relationship, Phone_Number 
                     FROM emergency_contact WHERE Employee_ID = ?";
    $emergencyStmt = $conn->prepare($emergencySql);
    $emergencyStmt->bind_param("i", $employeeId);
    $emergencyStmt->execute();
    $emergencyResult = $emergencyStmt->get_result();
    $emergencyContact = $emergencyResult->fetch_assoc();
    
    // Insert employee and emergency contact infomration into 'terminated_employee_log'
    $insertLogSql = "INSERT INTO terminated_employee_log (
                        Employee_ID, Employee_Name, Position, Department, Office, Salary, Email, Date_of_Birth, 
                        Home_Address, Hired_Date, Contract_Type, National_Insurance_Number, 
                        Emergency_Name, Emergency_Relationship, Emergency_Phone_Number, 
                        Termination_Date, Deleted_By
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), ?)";
                    
    $logStmt = $conn->prepare($insertLogSql);

    $logStmt->bind_param(
        "issssdsssssssssi", 
        $employee['Employee_ID'],
        $employee['Employee_Name'],
        $employee['Position'],
        $employee['Department_Name'],
        $employee['Office_Name'],
        $employee['Salary'],
        $employee['Email'],
        $employee['Date_of_Birth'],
        $employee['Home_Address'],
        $employee['Hired_Date'],
        $employee['Contract_Type'],
        $employee['National_Insurance_Number'],
        $emergencyContact['Emergency_Name'],
        $emergencyContact['Relationship'],
        $emergencyContact['Phone_Number'],
        $deletedBy
    );
    $logStmt->execute();

    // Delete employee information
    $deleteEmployeeSql = "DELETE FROM employee WHERE Employee_ID = ?";
    $deleteEmployeeStmt = $conn->prepare($deleteEmployeeSql);
    $deleteEmployeeStmt->bind_param("i", $employeeId);
    $deleteEmployeeStmt->execute();

    // Delete emergency contact information
    $deleteEmergencySql = "DELETE FROM emergency_contact WHERE Employee_ID = ?";
    $deleteEmergencyStmt = $conn->prepare($deleteEmergencySql);
    $deleteEmergencyStmt->bind_param("i", $employeeId);
    $deleteEmergencyStmt->execute();

    // Close all
    $stmt->close();
    $emergencyStmt->close();
    $logStmt->close();
    $deleteEmployeeStmt->close();
    $deleteEmergencyStmt->close();

    // Close database connection
    $conn->close();

    // Redirect to executive dashboard and pop out delete successful message
    header("Location: executive_dashboard.php?message=Employee Deleted Successfully");
    exit;
} else {
    echo "Invalid Employee ID";
    exit;
}
?>
