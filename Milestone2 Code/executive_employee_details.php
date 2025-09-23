<?php
require_once 'database_connection.php';

if (isset($_GET['id'])) {
    $employeeId = $_GET['id'];

    // Search other details of employee
    $sql = "SELECT employee.Employee_ID, Salary, Date_of_Birth, Home_Address, Contract_Type, National_Insurance_Number,
            Emergency_Name, Relationship, Phone_Number, Office_Name
            FROM employee
            LEFT JOIN emergency_contact
            ON emergency_contact.Employee_ID = employee.Employee_ID
            LEFT JOIN office
            ON employee.Office_ID = office.Office_ID
            WHERE employee.Employee_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $employeeId);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();

    echo "<td colspan='9'>";
    if ($employee) {
        echo "<strong>Office Name:</strong> {$employee['Office_Name']}<br>";
        echo "<strong>Salary:</strong> {$employee['Salary']}<br>";
        echo "<strong>Date of Birth:</strong> {$employee['Date_of_Birth']}<br>";
        echo "<strong>Home Address:</strong> {$employee['Home_Address']}<br>";
        echo "<strong>Contract Type:</strong> {$employee['Contract_Type']}<br>";
        echo "<strong>National Insurance Number:</strong> {$employee['National_Insurance_Number']}<br>";
        echo "<strong>Emergency Name:</strong> {$employee['Emergency_Name']}<br>";
        echo "<strong>Emergency Relationship:</strong> {$employee['Relationship']}<br>";
        echo "<strong>Emergency Phone Number:</strong> {$employee['Phone_Number']}<br>";

        // Edit and Delete Button
        echo "<a href='executive_edit_employee_details.php?id={$employeeId}' class='btn btn-primary'>Edit</a>";
        echo "<a href='executive_delete_employee.php?id={$employeeId}' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this employee?\")'>Delete</a>";
    } else {
        echo "No employee found with the specified ID.";
    }
    echo "</td>";
    $stmt->close();
} else {
    echo "<td colspan='9'>No employee ID provided.</td>";
}

$conn->close();
?>
