<?php
require_once 'database_connection.php';
$selected_range = isset($_GET['range']) ? $_GET['range'] : 'month';
$current_date = date('Y-m-d');
$date_condition = '';
// Set filtered time range
if ($selected_range === 'month') {
    $start_date = date('Y-m-01', strtotime($current_date)); // First day of the month
    $end_date = date('Y-m-t', strtotime($current_date));    // Last day of the month
} elseif ($selected_range === 'quarter') {
    $current_month = date('n', strtotime($current_date));
    $current_year = date('Y', strtotime($current_date));
    if ($current_month <= 3) {
        $start_date = "$current_year-01-01";
        $end_date = "$current_year-03-31";
    } elseif ($current_month <= 6) {
        $start_date = "$current_year-04-01";
        $end_date = "$current_year-06-30";
    } elseif ($current_month <= 9) {
        $start_date = "$current_year-07-01";
        $end_date = "$current_year-09-30";
    } else {
        $start_date = "$current_year-10-01";
        $end_date = "$current_year-12-31";
    }
} elseif ($selected_range === 'year') {
    $start_date = date('Y-01-01', strtotime($current_date)); // First day of the year
    $end_date = date('Y-12-31', strtotime($current_date));   // Last day of the year
}
$date_condition = "AND l.Start_Date >= '$start_date' AND l.End_Date <= '$end_date'";


// Get the filtered approved application details
$approved_sql = "SELECT e.Employee_ID, e.Employee_Name, d.Department_Name AS Department, 
                l.Leave_Type, DATEDIFF(l.End_Date, l.Start_Date) + 1 AS Absence_Days
                FROM employee_leave l
                INNER JOIN employee e 
                ON l.Employee_ID = e.Employee_ID
                INNER JOIN department d 
                ON e.Department_ID = d.Department_ID
                WHERE l.Progress = 'Approved' $date_condition
                ORDER BY d.Department_Name, e.Employee_Name
                ";
$approved_result = $conn->query($approved_sql);
// Calculate each department absence rate
$attendance_sql = "SELECT d.Department_Name AS Department,  
                    ROUND(
                        COALESCE(
                            (1 - (SUM(
                                CASE 
                                    WHEN l.Start_Date IS NOT NULL AND l.End_Date IS NOT NULL 
                                    THEN DATEDIFF(l.End_Date, l.Start_Date) + 1 
                                    ELSE 0 
                                END
                            ) / NULLIF(SUM(DATEDIFF('$end_date', '$start_date') + 1) * COUNT(e.Employee_ID), 0))) * 100, 
                            100
                        ), 
                        2
                    ) AS Attendance_Rate
                    FROM department d
                    LEFT JOIN employee e ON d.Department_ID = e.Department_ID
                    LEFT JOIN employee_leave l ON e.Employee_ID = l.Employee_ID
                    WHERE 1=1 $date_condition
                    GROUP BY d.Department_Name
                    ORDER BY d.Department_Name
                    ";
$all_departments = ["Operations", "Marketing", "Executive", "Technology", "Finance"];              
$attendance_result = $conn->query($attendance_sql);
$department_data = [];
if ($attendance_result->num_rows > 0) {
    while ($row = $attendance_result->fetch_assoc()) {
        $department_data[$row['Department']] = $row['Attendance_Rate'];
    }
}
foreach ($all_departments as $department) {
    if (!array_key_exists($department, $department_data)) {
        $department_data[$department] = 100;
    }
}
ksort($department_data);
if (!$approved_result || !$attendance_result) {
    die("Query failed: " . $conn->error);
}
// Close connection
$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Attendance Report</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- JS PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <h2 class="text-center">Employee Attendance Report</h2>

        <!-- Select Time Range Button -->
        <div class="dropdown">
            <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownTimeRange" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                Time Range: <?php echo ucfirst($selected_range); ?>
            </button>
            <div class="dropdown-menu" aria-labelledby="dropdownTimeRange">
                <a class="dropdown-item" href="?range=month">Month</a>
                <a class="dropdown-item" href="?range=quarter">Quarter</a>
                <a class="dropdown-item" href="?range=year">Year</a>
            </div>
        </div>

        <!-- Approved Application Table-->
        <h3>Approved Absences</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Name</th>
                    <th>Department</th>
                    <th>Absence Days</th>
                    <th>Leave Type</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($approved_result->num_rows > 0): ?>
                    <?php while ($row = $approved_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['Employee_ID']); ?></td>
                            <td><?php echo htmlspecialchars($row['Employee_Name']); ?></td>
                            <td><?php echo htmlspecialchars($row['Department']); ?></td>
                            <td><?php echo htmlspecialchars($row['Absence_Days']); ?></td>
                            <td><?php echo htmlspecialchars($row['Leave_Type']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="5" class="text-center">No Approved Records Found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Department Attendance Rates Table -->
        <h3>Department Attendance Rates</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Department</th>
                    <th>Average Attendance Rate (%)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($department_data)): ?>
                    <?php foreach ($department_data as $department => $attendance_rate): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($department); ?></td>
                            <td><?php echo htmlspecialchars($attendance_rate); ?>%</td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="2" class="text-center">No Data Found</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <!-- Download Report -->
        <a href="#" id="downloadPDF" class="btn btn-primary mt-3">Download Report</a>
        <!-- Return to Dashboard -->
        <a href="executive_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>
    
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    
    <!-- Create PDF Logic -->
    <script>
    document.getElementById("downloadPDF").addEventListener("click", function () {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();
        
        // Set the font size
        doc.setFontSize(18);

        // Set the page width
        const pageWidth = doc.internal.pageSize.getWidth();

        // Set the report title in the center
        const title = "Employee Attendance Report";
        doc.text(title, pageWidth / 2, 10, { align: "center" });
        
        // Set the selected time range in the center
        const selectedRange = document.querySelector("#dropdownTimeRange").textContent.trim();
        doc.setFontSize(12);
        doc.text(selectedRange, pageWidth / 2, 20, { align: "center" });
        
        // Set approved application table
        const approvedTable = document.querySelector("table:nth-of-type(1)");
        doc.setFontSize(14);
        doc.text("Approved Absences", 10, 30);
        doc.autoTable({ html: approvedTable, startY: 35 });
        
        // Set department attendance rates table
        const attendanceTable = document.querySelector("table:nth-of-type(2)");
        const nextY = doc.lastAutoTable.finalY + 10;
        doc.text("Department Attendance Rates", 10, nextY);
        doc.autoTable({ html: attendanceTable, startY: nextY + 5 });
        
        // Save as PDF file
        doc.save("Attendance_Report.pdf");
    });
    </script>
</body>
</html>
