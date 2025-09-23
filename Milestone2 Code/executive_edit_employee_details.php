<!-- check log in status -->
<?php
session_start();

require_once 'database_connection.php';

// Check if an employee ID is provided
if (isset($_GET['id'])) {
    $employeeId = $_GET['id'];

    // Fetch employee details
    $sql = "SELECT employee.Employee_ID, Employee_Name, Position, Department_Name, Office_Name, Salary, Email,
            Date_of_Birth, Home_Address, Hired_Date, Contract_Type, National_Insurance_Number,
            Emergency_Name, Relationship, Phone_Number
            FROM employee
            LEFT JOIN emergency_contact
            ON employee.Employee_ID = emergency_contact.Employee_ID
            LEFT JOIN department
            ON employee.Department_ID = department.Department_ID
            LEFT JOIN office
            ON employee.Office_ID = office.Office_ID
            WHERE employee.Employee_ID = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $employeeId);
    $stmt->execute();
    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();

    // Check if the form is submitted
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Get updated data from the form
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
        // Get original position and salary
        $oldPosition = $employee['Position'];
        $oldSalary = $employee['Salary'];
    
        // Check promotion flag
        $isPromotion = isset($_POST['isPromotion']) && $_POST['isPromotion'] === "yes";

        // Apply a 3.5% increase to salary if it's a promotion
        if ($isPromotion) {
            $salary = $_POST['salary'];
            $salary = $salary * 1.035;  // Increase salary by 3.5%
        } else {
            $salary = $_POST['salary'];
        }

        // If promotion, insert old & new position and salary to 'promotion_history'
        if ($position !== $oldPosition && $salary != $oldSalary) {
            $promotionSql = "INSERT INTO promotion_history (Employee_ID, Promotion_date, Old_Position, New_Position, Old_Salary, New_Salary) 
                             VALUES (?, CURDATE(), ?, ?, ?, ?)";
            $promotionStmt = $conn->prepare($promotionSql);
            $promotionStmt->bind_param("issdd", $employeeId, $oldPosition, $position, $oldSalary, $salary);
            $promotionStmt->execute();
            $promotionStmt->close();
        }

        // Update employee data
        $updateEmployeeSql = "UPDATE employee 
                      SET Employee_Name = ?, Position = ?, Salary = ?, 
                          Email = ?, Date_of_Birth = ?, Home_Address = ?, 
                          Hired_Date = ?, Contract_Type = ?, National_Insurance_Number = ? 
                      WHERE Employee_ID = ?";
        $updateEmployeeStmt = $conn->prepare($updateEmployeeSql);
        $updateEmployeeStmt->bind_param(
            "sssssssssi",
            $name,
            $position,
            $salary,
            $email,
            $dateOfBirth,
            $address,
            $hiredDate,
            $contractType,
            $nationalInsurance,
            $employeeId
        );
        $updateEmployeeStmt->execute();
        $updateEmployeeStmt->close();

        // Update department ID
        $updateDepartmentSql = "UPDATE employee 
                                SET Department_ID = 
                                (SELECT Department_ID FROM department WHERE Department_Name = ?) 
                                WHERE Employee_ID = ?";
        $updateDepartmentStmt = $conn->prepare($updateDepartmentSql);
        $updateDepartmentStmt->bind_param("si", $departmentName, $employeeId);
        $updateDepartmentStmt->execute();
        $updateDepartmentStmt->close();

        // Update office ID
        $updateOfficeSql = "UPDATE employee 
                            SET Office_ID = 
                            (SELECT Office_ID FROM office WHERE Office_Name = ?) 
                            WHERE Employee_ID = ?";
        $updateOfficeStmt = $conn->prepare($updateOfficeSql);
        $updateOfficeStmt->bind_param("si", $officeName, $employeeId);
        $updateOfficeStmt->execute();
        $updateOfficeStmt->close();

        // Update emergency contact table
        $updateEmergencySql = "UPDATE emergency_contact 
                               SET Emergency_Name = ?, Relationship = ?, Phone_Number = ? 
                               WHERE Employee_ID = ?";
        $updateEmergencyStmt = $conn->prepare($updateEmergencySql);
        $updateEmergencyStmt->bind_param("sssi", $emergencyName, $relationship, $phoneNumber, $employeeId);
        $updateEmergencyStmt->execute();
        $updateEmergencyStmt->close();
    
        // Redirect back to dashboard
        header("Location: executive_dashboard.php?message=Employee Edited Successfully");
        exit;
    }
    $stmt->close();
} else {
    echo "No employee ID provided.";
    exit;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee Profile</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<!-- Edit Employee Profile Page -->
<div class="container mt-5">
    <h2>Edit Employee Profile</h2>
    <!-- Update Information Form -->
    <form method="POST" action="">
        <!-- Hidden field to indicate if the position change is a promotion -->
        <input type="hidden" id="isPromotion" name="isPromotion" value="">
        <!-- Update Name -->
        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($employee['Employee_Name']); ?>" required>
        </div>
        <!-- Position Options -->
        <div class="form-group">
            <label for="position">Position</label>
            <select class="form-control" id="position" name="position" required>
                <option value="CEO" <?php if ($employee['Position'] == 'CEO') echo 'selected'; ?>>CEO</option>
                <option value="COO" <?php if ($employee['Position'] == 'COO') echo 'selected'; ?>>COO</option>
                <option value="CFO" <?php if ($employee['Position'] == 'CFO') echo 'selected'; ?>>CFO</option>
                <option value="CMO" <?php if ($employee['Position'] == 'CMO') echo 'selected'; ?>>CMO</option>
                <option value="CTO" <?php if ($employee['Position'] == 'CTO') echo 'selected'; ?>>CTO</option>
                <option value="PA" <?php if ($employee['Position'] == 'PA') echo 'selected'; ?>>PA</option>
                <option value="Health & Safety Officer" <?php if ($employee['Position'] == 'Health & Safety Officer') echo 'selected'; ?>>Health & Safety Officer</option>
                <option value="Factory Worker" <?php if ($employee['Position'] == 'Factory Worker') echo 'selected'; ?>>Factory Worker</option>
                <option value="Delivery Driver" <?php if ($employee['Position'] == 'Delivery Driver') echo 'selected'; ?>>Delivery Driver</option>
                <option value="Accountant" <?php if ($employee['Position'] == 'Accountant') echo 'selected'; ?>>Accountant</option>
                <option value="Financial Analyst" <?php if ($employee['Position'] == 'Financial Analyst') echo 'selected'; ?>>Financial Analyst</option>
                <option value="Brand Developer" <?php if ($employee['Position'] == 'Brand Developer') echo 'selected'; ?>>Brand Developer</option>
                <option value="Industry Researcher" <?php if ($employee['Position'] == 'Industry Researcher') echo 'selected'; ?>>Industry Researcher</option>
                <option value="Product Designer" <?php if ($employee['Position'] == 'Product Designer') echo 'selected'; ?>>Product Designer</option>
                <option value="Front End Developer" <?php if ($employee['Position'] == 'Front End Developer') echo 'selected'; ?>>Front End Developer</option>
                <option value="Back End Developer" <?php if ($employee['Position'] == 'Back End Developer') echo 'selected'; ?>>Back End Developer</option>
                <option value="Full Stack Developer" <?php if ($employee['Position'] == 'Full Stack Developer') echo 'selected'; ?>>Full Stack Developer</option>
                <option value="Junior Developer" <?php if ($employee['Position'] == 'Junior Developer') echo 'selected'; ?>>Junior Developer</option>
                <option value="Cyber Security" <?php if ($employee['Position'] == 'Cyber Security') echo 'selected'; ?>>Cyber Security</option>
            </select>
        </div>
        <!-- Department Options -->
        <div class="form-group">
            <label for="department_name">Department</label>
            <select class="form-control" id="department_name" name="department_name" required>
                <option value="Executive" <?php if ($employee['Department_Name'] == 'Executive') echo 'selected'; ?>>Executive</option>
                <option value="Operations" <?php if ($employee['Department_Name'] == 'Operations') echo 'selected'; ?>>Operations</option>
                <option value="Marketing" <?php if ($employee['Department_Name'] == 'Marketing') echo 'selected'; ?>>Marketing</option>
                <option value="Technology" <?php if ($employee['Department_Name'] == 'Technology') echo 'selected'; ?>>Technology</option>
                <option value="Finance" <?php if ($employee['Department_Name'] == 'Finance') echo 'selected'; ?>>Finance</option>
            </select>
        </div>
        <!-- Office Options -->
        <div class="form-group">
            <label for="office_name">Office</label>
            <select class="form-control" id="office_name" name="office_name" required>
                <option value="England Central Distribution Centre" <?php if ($employee['Office_Name'] == 'England Central Distribution Centre') echo 'selected'; ?>>England Central Distribution Centre</option>
                <option value="Scotland Distribution Centre" <?php if ($employee['Office_Name'] == 'Scotland Distribution Centre') echo 'selected'; ?>>Scotland Distribution Centre</option>
                <option value="Lewis Building" <?php if ($employee['Office_Name'] == 'Lewis Building') echo 'selected'; ?>>Lewis Building</option>
                <option value="England North Distribution Centre" <?php if ($employee['Office_Name'] == 'England North Distribution Centre') echo 'selected'; ?>>England North Distribution Centre</option>
                <option value="Wales Distribution Centre" <?php if ($employee['Office_Name'] == 'Wales Distribution Centre') echo 'selected'; ?>>Wales Distribution Centre</option>
                <option value="England South Distribution Centre" <?php if ($employee['Office_Name'] == 'England South Distribution Centre') echo 'selected'; ?>>England South Distribution Centre</option>
                <option value="Kilburn Building" <?php if ($employee['Office_Name'] == 'Kilburn Building') echo 'selected'; ?>>Kilburn Building</option>
                <option value="Northern Ireland Distribution Centre" <?php if ($employee['Office_Name'] == 'Northern Ireland Distribution Centre') echo 'selected'; ?>>Northern Ireland Distribution Centre</option>
                <option value="Broadgate Tower" <?php if ($employee['Office_Name'] == 'Broadgate Tower') echo 'selected'; ?>>Broadgate Tower</option>
            </select>
        </div>
        <!-- Update Salary -->
        <div class="form-group">
            <label for="salary">Salary</label>
            <input type="number" class="form-control" id="salary" name="salary" value="<?php echo htmlspecialchars($employee['Salary']); ?>" required>
        </div>
        <!-- Update Email -->
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($employee['Email']); ?>" required>
        </div>
        <!-- Update Date of Birth -->
        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="<?php echo htmlspecialchars($employee['Date_of_Birth']); ?>" required>
        </div>
        <!-- Update Address -->
        <div class="form-group">
            <label for="address">Home Address</label>
            <input type="text" class="form-control" id="address" name="address" value="<?php echo htmlspecialchars($employee['Home_Address']); ?>" required>
        </div>
        <!-- Update Hired Date -->
        <div class="form-group">
            <label for="hired_date">Hired Date</label>
            <input type="date" class="form-control" id="hired_date" name="hired_date" value="<?php echo htmlspecialchars($employee['Hired_Date']); ?>" required>
        </div>
        <!-- Contract Type Options -->
        <div class="form-group">
            <label for="contract_type">Contract Type</label>
            <select class="form-control" id="contract_type" name="contract_type" required>
                <option value="Full-Time" <?php if ($employee['Contract_Type'] == 'Full-Time') echo 'selected'; ?>>Full-Time</option>
                <option value="Part-Time" <?php if ($employee['Contract_Type'] == 'Part-Time') echo 'selected'; ?>>Part-Time</option>
                <option value="Freelance" <?php if ($employee['Contract_Type'] == 'Freelance') echo 'selected'; ?>>Freelance</option>
                <option value="Internship" <?php if ($employee['Contract_Type'] == 'Internship') echo 'selected'; ?>>Internship</option>
            </select>
        </div>
        <!-- Update National Insurance Number -->
        <div class="form-group">
            <label for="national_insurance">National Insurance Number</label>
            <input type="text" class="form-control" id="national_insurance" name="national_insurance" value="<?php echo htmlspecialchars($employee['National_Insurance_Number']); ?>" required>
        </div>
        <!-- Update Emergency Contact Information -->
        <div class="form-group">
            <label for="emergency_name">Emergency Contact Name</label>
            <input type="text" class="form-control" id="emergency_name" name="emergency_name" value="<?php echo htmlspecialchars($employee['Emergency_Name']); ?>">
        </div>
        <div class="form-group">
            <label for="relationship">Relationship</label>
            <input type="text" class="form-control" id="relationship" name="relationship" value="<?php echo htmlspecialchars($employee['Relationship']); ?>">
        </div>
        <div class="form-group">
            <label for="phone_number">Emergency Phone Number</label>
            <input type="text" class="form-control" id="phone_number" name="phone_number" value="<?php echo htmlspecialchars($employee['Phone_Number']); ?>">
        </div>
        <!-- Hidden fields to store original values -->
        <input type="hidden" id="originalPosition" name="originalPosition" value="<?php echo $employee['Position']; ?>">
        <input type="hidden" id="originalSalary" name="originalSalary" value="<?php echo $employee['Salary']; ?>">
        <!-- Button -->
        <button type="submit" class="btn btn-primary">Save Changes</button>
        <a href="executive_dashboard.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
// Track the change of Position
document.addEventListener("DOMContentLoaded", function () {
    // Get the Position
    const positionSelect = document.getElementById("position");

    // Add a change event listener to the Position
    positionSelect.addEventListener("change", function () {
        // Prompt the user to confirm if this is a promotion with a salary increase
        const isPromotion = confirm(
            "You have selected a new position. Is this a promotion with a salary increase? Click 'OK' to confirm promotion, or 'Cancel' if it's a regular transfer."
        );

        if (isPromotion) {
            // If it is a promotion, mark it as a promotion
            document.getElementById("isPromotion").value = "yes";
        } else {
            // If it is not a promotion, clear the promotion marker
            document.getElementById("isPromotion").value = "";
        }
    });
});
</script>
</body>
</html>