<?php
session_start();
require_once 'database_connection.php';

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

// Fetch the choosen filter
$selected_department = isset($_GET['department']) ? $_GET['department'] : '';
$selected_position = isset($_GET['position']) ? $_GET['position'] : '';
$selected_range = isset($_GET['range']) ? $_GET['range'] : '';
$selected_time_period = isset($_GET['time_period']) ? $_GET['time_period'] : '';

// Determine the current page number
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$results_per_page = 10; // Number of results per page
$offset = ($page - 1) * $results_per_page; // Calculate the offset
?>


<?php
// Construct query for fetching employee data
$sql = "SELECT 
            Employee_ID, 
            Employee_Name, 
            Department_Name AS Department, 
            Position, 
            Salary, 
            Hired_Date,
            (Salary + 200 + 300 + 
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 1 THEN 200
                    WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 2 THEN 500
                    WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 5 THEN 800
                    ELSE 1200
                END - 
                Salary * 0.0075 - 
                Salary * 0.04 - 
                CASE 
                    WHEN Salary > 125140 THEN 
                        (Salary - 125140) * 0.45 + (125140 - 50270) * 0.40 + (50270 - 12570) * 0.20
                    WHEN Salary > 50270 THEN 
                        (Salary - 50270) * 0.40 + (50270 - 12570) * 0.20
                    WHEN Salary > 12570 THEN 
                        (Salary - 12570) * 0.20
                    ELSE 0
                END) AS Total
        FROM employee
        LEFT JOIN department ON employee.Department_ID = department.Department_ID
        WHERE 1=1";

$params = [];
$types = "";
// Add dynamic conditions
if (!empty($selected_department)) {
    $sql .= " AND Department_Name = ?";
    $params[] = $selected_department;
    $types .= "s";
}
if (!empty($selected_position)) {
    $sql .= " AND Position = ?";
    $params[] = $selected_position;
    $types .= "s";
}
if (!empty($selected_range)) {
    if ($selected_range === '0-20000') {
        $sql .= " HAVING Total BETWEEN 0 AND 20000";
    } elseif ($selected_range === '20001-50000') {
        $sql .= " HAVING Total BETWEEN 20001 AND 50000";
    } elseif ($selected_range === '50001-100000') {
        $sql .= " HAVING Total BETWEEN 50001 AND 100000";
    } elseif ($selected_range === '100001+') {
        $sql .= " HAVING Total > 100001";
    }
}
// Add sorting and pagination
$sql .= " ORDER BY Employee_ID LIMIT ? OFFSET ?";
$params[] = $results_per_page;
$params[] = $offset;
$types .= "ii";
// Prepare the statement
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
// Bind parameters dynamically
if (!empty($params)) {
    call_user_func_array(
        array($stmt, 'bind_param'),
        array_merge(array($types), refValues($params))
    );
}
// Execute the statement to get payroll details
$stmt->execute();
$result = $stmt->get_result();
?>


<?php
// Construct query to calculate the number of pages
$count_sql = "SELECT COUNT(*) AS total 
              FROM employee
              LEFT JOIN department ON employee.Department_ID = department.Department_ID
              WHERE 1=1";

// Add dynamic conditions
$count_params = [];
$count_types = "";
if (!empty($selected_department)) {
    $count_sql .= " AND Department_Name = ?";
    $count_params[] = $selected_department;
    $count_types .= "s";
}
if (!empty($selected_position)) {
    $count_sql .= " AND Position = ?";
    $count_params[] = $selected_position;
    $count_types .= "s";
}
if (!empty($selected_range)) {
    if ($selected_range === '0-20000') {
        $count_sql .= " AND Salary BETWEEN 0 AND 20000";
    } elseif ($selected_range === '20001-50000') {
        $count_sql .= " AND Salary BETWEEN 20001 AND 50000";
    } elseif ($selected_range === '50001-100000') {
        $count_sql .= " AND Salary BETWEEN 50001 AND 100000";
    } elseif ($selected_range === '100001+') {
        $count_sql .= " AND Salary > 100001";
    }
}
// Prepare the query
$count_stmt = $conn->prepare($count_sql);
if (!$count_stmt) {
    die("SQL Prepare Error: " . $conn->error);
}
// Bind count parameters dynamically
if (!empty($count_params)) {
    call_user_func_array(
        array($count_stmt, 'bind_param'),
        array_merge(array($count_types), refValues($count_params))
    );
}
// Execute the query to get page information
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_results = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_results / $results_per_page);
?>


<?php
// Construct query to calculate the singlePayroll
$singlePayrollSql = "SELECT
                        (Salary + 200 + 300 + 
                        CASE 
                            WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 1 THEN 200
                            WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 2 THEN 500
                            WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 5 THEN 800
                            ELSE 1200
                        END - 
                        Salary * 0.0075 - 
                        Salary * 0.04 - 
                        CASE 
                            WHEN Salary > 125140 THEN 
                                (Salary - 125140) * 0.45 + (125140 - 50270) * 0.40 + (50270 - 12570) * 0.20
                            WHEN Salary > 50270 THEN 
                                (Salary - 50270) * 0.40 + (50270 - 12570) * 0.20
                            WHEN Salary > 12570 THEN 
                                (Salary - 12570) * 0.20
                            ELSE 0
                        END) AS singlePayroll
                    FROM employee
                    LEFT JOIN department ON employee.Department_ID = department.Department_ID
                    WHERE 1=1";

$params = [];
$types = '';
// Add dynamic conditions
if (!empty($selected_department)) {
    $singlePayrollSql .= " AND Department_Name = ?";
    $params[] = $selected_department;
    $types .= "s";
}
if (!empty($selected_position)) {
    $singlePayrollSql .= " AND Position = ?";
    $params[] = $selected_position;
    $types .= "s";
}
if (!empty($selected_range)) {
    if ($selected_range === '0-20000') {
        $singlePayrollSql .= " HAVING singlePayroll BETWEEN 0 AND 20000";
    } elseif ($selected_range === '20001-50000') {
        $singlePayrollSql .= " HAVING singlePayroll BETWEEN 20001 AND 50000";
    } elseif ($selected_range === '50001-100000') {
        $singlePayrollSql .= " HAVING singlePayroll BETWEEN 50001 AND 100000";
    } elseif ($selected_range === '100001+') {
        $singlePayrollSql .= " HAVING singlePayroll > 100001";
    }
}
// Prepare the query
$singleStmt = $conn->prepare($singlePayrollSql);
if (!$singleStmt) {
    die("SQL Prepare Error for Payroll Calculation: " . $conn->error);
}
// Bind parameters dynamically
if (!empty($params)) {
    call_user_func_array(
        array($singleStmt, 'bind_param'),
        array_merge(array($types), refValues($params))
    );
}
// Execute the query
$singleStmt->execute();
$singleResult = $singleStmt->get_result();
// Counters
$totalPayroll = 0;
$filteredEmployeeNumber = 0;
while ($row = $singleResult->fetch_assoc()) {
    $totalPayroll += $row['singlePayroll'];
    $filteredEmployeeNumber++;
}
$averageSalary = $totalPayroll / $filteredEmployeeNumber;
// Adjust the time period
if (!empty($selected_time_period)) {
    if ($selected_time_period == 'Monthly') {
        $totalPayroll = $totalPayroll / 12;
        $averageSalary = $averageSalary / 12;
    } elseif ($selected_time_period == 'Quarterly') {
        $totalPayroll = $totalPayroll / 4;
        $averageSalary = $averageSalary / 4;
    }
}
?>


<?php
// Close Connection
$stmt->close();
$count_stmt->close();
$conn->close();
// Return array to reference
function refValues($arr) {
    if (strnatcmp(phpversion(), '5.3') >= 0) {
        $refs = array();
        foreach ($arr as $key => $value) {
            $refs[$key] = &$arr[$key];
        }
        return $refs;
    }
    return $arr;
}
$positions = [
    "Health & Safety Officer",
    "Factory Worker",
    "Delivery Driver",
    "Accountant",
    "Financial Analyst",
    "Brand Developer",
    "Industry Researcher",
    "Product Designer",
    "Front End Developer",
    "Back End Developer",
    "Full Stack Developer",
    "Junior Developer",
    "Cyber Security",
    "CEO",
    "COO",
    "CFO",
    "CMO",
    "CTO",
    "PA"
];
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payroll Report</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- JS PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.4.0/jspdf.umd.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>
</head>
    <style>
        .details-row {
            display: none;
        }
        .filter-buttons {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <!-- Title -->
        <h1 class="text-center mb-5">Payroll Report</h1>

        <!-- Filter Buttons -->
        <div class="filter-buttons">
            <!-- Position Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownPosition" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Position: <?php echo $selected_position ? htmlspecialchars($selected_position) : 'All'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownPosition">
                    <a class="dropdown-item" href="executive_payroll_report.php">All</a>
                    <?php foreach ($positions as $position): ?>
                        <a class="dropdown-item" href="executive_payroll_report.php?position=<?php echo urlencode($position); ?>">
                            <?php echo htmlspecialchars($position); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Department Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownDepartment" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Department: <?php echo $selected_department ? htmlspecialchars($selected_department) : 'All'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownDepartment">
                    <a class="dropdown-item" href="executive_payroll_report.php?position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">All</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=Operations&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Operations</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=Marketing&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Marketing</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=Executive&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Executive</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=Technology&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Technology</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=Finance&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Finance</a>
                </div>
            </div>

            <!-- Range Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownRange" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Annual Range: <?php echo $selected_range ? htmlspecialchars($selected_range) : 'All'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownRange">
                    <a class="dropdown-item" href="executive_payroll_report.php?department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">All</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=0-20000&time_period=<?php echo urlencode($selected_time_period); ?>">0 - 20,000</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=20001-50000&time_period=<?php echo urlencode($selected_time_period); ?>">20,001 - 50,000</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=50001-100000&time_period=<?php echo urlencode($selected_time_period); ?>">50,001 - 100,000</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=100001+&time_period=<?php echo urlencode($selected_time_period); ?>">100,001+</a>
                </div>
            </div>

            <!-- Time Periods Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownTimePeriod" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Time Period: <?php echo $selected_time_period ? htmlspecialchars($selected_time_period) : 'Annually'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownTimePeriod">
                    <a class="dropdown-item" href="executive_payroll_report.php?time_period=Monthly&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>">Monthly</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?time_period=Quarterly&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>">Quarterly</a>
                    <a class="dropdown-item" href="executive_payroll_report.php?time_period=Annually&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>">Annually</a>
                </div>
            </div>
        </div>

        <!-- Table for Payroll Report -->
        <table class="table table-bordered">
            <!-- Column Names -->
            <thead>
                <tr>
                    <th>Employee ID</th>
                    <th>Employee Name</th>
                    <th>Department</th>
                    <th>Position</th>
                    <th>Salary</th>
                    <th>Rewardings(+)</th>
                    <th>Deductions(-)</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <!-- Column Data -->
            <tbody>
                <!-- Check if there are any records to display -->
                <?php if ($result->num_rows > 0): ?>
                    <!-- Loop through each record -->
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <?php
                        // Calculate incentives based on years of enrollment
                        $hiredDate = new DateTime($row['Hired_Date']);
                        $currentDate = new DateTime();
                        $yearsOfService = $currentDate->diff($hiredDate)->y;

                        if ($yearsOfService < 1) {
                            $incentives = 200;
                        } elseif ($yearsOfService < 2) {
                            $incentives = 500;
                        } elseif ($yearsOfService < 5) {
                            $incentives = 800;
                        } else {
                            $incentives = 1200;
                        }

                        // Fixed allowances and bonuses
                        $allowance = 200;
                        $bonuses = 300;

                        // Calculate rewardings total
                        $rewardings = $bonuses + $incentives + $allowance;

                        // Calculate tax based on salary and UK tax bands
                        $salary = $row['Salary'];
                        $tax = 0;

                        if ($salary > 125140) {
                            $tax = ($salary - 125140) * 0.45 + (125140 - 50270) * 0.40 + (50270 - 12570) * 0.20;
                        }elseif ($salary > 50270) {
                            $tax = ($salary - 50270) * 0.40 + (50270 - 12570) * 0.20;
                        }elseif ($salary > 12570) {
                            $tax = ($salary - 12570) * 0.20;
                        }

                        // Calculate deductions total
                        $medicalInsurance = $salary * 0.0075; // 0.75%
                        $pension = $salary * 0.04; // 4%

                        $deductions = $tax + $medicalInsurance + $pension;

                        // Calculate total
                        $total = $salary + $rewardings - $deductions;

                        // Get selected time period
                        $selected_time_period = isset($_GET['time_period']) ? $_GET['time_period'] : '';

                        // Coefficient of time period
                        $time_factor = 1;
                        if ($selected_time_period === 'Monthly') {
                            $time_factor = 12;
                        } elseif ($selected_time_period === 'Quarterly') {
                            $time_factor = 4;
                        }

                        // Ajust the column data according to the choosen time period
                        $total = $total / $time_factor;
                        $salary = $salary / $time_factor;
                        $bonuses = $bonuses / $time_factor;
                        $incentives = $incentives / $time_factor;
                        $allowance = $allowance / $time_factor;
                        $rewardings = $rewardings / $time_factor;
                        $tax = $tax / $time_factor;
                        $medicalInsurance =  $medicalInsurance / $time_factor;
                        $pension = $pension / $time_factor;
                        $deductions = $deductions / $time_factor;
                        ?>
                    
                        <!-- Display main row with employee details -->
                        <tr>
                            <td><?php echo htmlspecialchars($row['Employee_ID']); ?></td>
                            <td><?php echo htmlspecialchars($row['Employee_Name']); ?></td>
                            <td><?php echo htmlspecialchars($row['Department']); ?></td>
                            <td><?php echo htmlspecialchars($row['Position']); ?></td>
                            <td><?php echo number_format($salary, 2); ?></td>
                            <td><?php echo number_format($rewardings, 2); ?></td>
                            <td><?php echo number_format($deductions, 2); ?></td>
                            <td><?php echo number_format($total, 2); ?></td>
                            <td>
                                <button class="btn btn-info view-details" data-toggle="collapse" data-target="#details-<?php echo $row['Employee_ID']; ?>">
                                    View Details
                                </button>
                            </td>
                        </tr>
                        
                        <!-- Collapsible Row for Details -->
                        <tr id="details-<?php echo $row['Employee_ID']; ?>" class="details-row">
                            <td colspan="9">
                                <strong>- Rewardings(+):</strong><br>
                                &emsp;Bonuses: <?php echo number_format($bonuses, 2); ?><br>
                                &emsp;Incentives: <?php echo number_format($incentives, 2); ?><br>
                                &emsp;Allowance: <?php echo number_format($allowance, 2); ?><br>
                                <strong>- Deductions(-):</strong><br>
                                &emsp;Taxes: <?php echo number_format($tax, 2); ?><br>
                                &emsp;Insurance: <?php echo number_format($medicalInsurance, 2); ?><br>
                                &emsp;Pension: <?php echo number_format($pension, 2); ?><br>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="9" class="text-center">No records found</td></tr>
                <?php endif; ?>  
            </tbody>
        </table>

        <!-- Export Buttons and Pagination Bar and Total & Average -->
        <div class="d-flex justify-content-between align-items-center mt-4">
            <!-- Export Buttons -->
            <div> 
                <div class="export-buttons">
                    <a href="executive_payroll_csv.php?department=<?php echo $selected_department; ?>&position=<?php echo $selected_position; ?>&range=<?php echo $selected_range; ?>&time_period=<?php echo $selected_time_period; ?>" class="btn btn-success">Download CSV</a>
                    <button id="downloadPDF" class='btn btn-primary'>Download PDF</button>
                </div>
            </div>
            
            <!-- Pagination Bar -->
            <nav aria-label="Page navigation" class="flex-grow-1 text-center">
                <ul class="pagination justify-content-center mb-0">
                    <!-- First & Previous Button -->
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=1&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">First</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page - 1; ?>&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Previous</a>
                        </li>
                    <?php endif; ?>
                    
                    <!-- Pagination Links -->
                    <?php for ($i = max(1, $page - 2); $i <= min($total_pages, $page + 2); $i++): ?>
                        <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                            <a class="page-link" href="?page=<?php echo $i; ?>&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <!-- Next & Last Button -->
                    <?php if ($page < $total_pages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $page + 1; ?>&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Next</a>
                        </li>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?php echo $total_pages; ?>&department=<?php echo urlencode($selected_department); ?>&position=<?php echo urlencode($selected_position); ?>&range=<?php echo urlencode($selected_range); ?>&time_period=<?php echo urlencode($selected_time_period); ?>">Last</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>

            <!-- Total & Average -->
            <div class="text-right">
                <h5>Total Payroll: <strong><?php echo number_format($totalPayroll, 2); ?></strong></h5>
                <h5>Average Salary: <strong><?php echo number_format($averageSalary, 2); ?></strong></h5>
            </div>
        </div>

        <a href="executive_dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <!-- Event Listener -->
    <script>
    // Event listener for 'View Details' button
    $(document).ready(function() {
        // Toggle the display of details on "View Details" button click
        $('.view-details').click(function() {
            var target = $(this).data('target');
            $(target).toggle();
        });
    });
    // Event listener for 'Filter' button
    $(document).ready(function() {
        $('.dropdown-toggle').dropdown();
    });
    </script>
    <!-- Export PDF -->
    <script>
        document.getElementById('downloadPDF').addEventListener('click', async () => {
            // Fetch payroll data from the PHP API
            const response = await fetch('executive_payroll_pdf.php');
            const data = await response.json();
            console.log(data);

            const { rows, total_payroll, average_payroll } = data;

            // Create a new jsPDF instance
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF('landscape');
            const pageWidth = doc.internal.pageSize.width;

            // Title
            doc.setFontSize(25);
            doc.text('Payroll Report', pageWidth/2 , 20, { align: 'center' });

            // Summary Section
            doc.setFontSize(12);
            doc.text(`Total Payroll: ${total_payroll.toFixed(2)}`, 14, 30);
            doc.text(`Average Salary: ${average_payroll.toFixed(2)}`, 14, 40);

            // Table Columns
            const columns = [
                'Employee ID', 'Employee Name', 'Department', 'Position', 'Salary',
                'Bonuses', 'Incentives', 'Allowance', 'Rewardings',
                'Tax', 'Insurance', 'Pension', 'Deductions', 'Total',
            ];

            // Map rows to match table structure
            const tableRows = rows.map(row => [
                row.Employee_ID,
                row.Employee_Name,
                row.Department,
                row.Position,
                row.Salary.toFixed(2),
                row.bonuses.toFixed(2),
                row.incentives.toFixed(2),
                row.allowance.toFixed(2),
                row.rewardings.toFixed(2),
                row.tax.toFixed(2),
                row.medicalInsurance.toFixed(2),
                row.pension.toFixed(2),
                row.deductions.toFixed(2),
                row.Total.toFixed(2),
            ]);

            // Generate table
            doc.autoTable({
                head: [columns],
                body: tableRows,
                startY: 50,
                theme: 'striped',
                styles: {
                    fontSize: 10,
                    cellPadding: 1,
                }
            });

            // Save the file
            doc.save('Payroll_Report.pdf');
        });
    </script>

</body>
</html>