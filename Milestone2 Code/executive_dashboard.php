<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
session_start();
// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

require_once 'database_connection.php';

// Determine the current page number
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$results_per_page = 10; // Number of results per page
$offset = ($page - 1) * $results_per_page;
// Fetch the search and filter options
$search = isset($_GET['search']) ? $_GET['search'] : '';
$selected_department = isset($_GET['department']) ? $_GET['department'] : '';
$selected_position = isset($_GET['position']) ? $_GET['position'] : '';
$selected_office = isset($_GET['office']) ? $_GET['office'] : '';
$selected_start = isset($_GET['hired_start']) ? $_GET['hired_start'] : '';
$selected_end = isset($_GET['hired_end']) ? $_GET['hired_end'] : '';
// Construct the base SQL query
$sql = "SELECT employee.Employee_ID AS ID, Employee_Name, Position, 
        Department_Name, Email, Hired_Date, 
        office.Office_Name AS Office
        FROM employee
        LEFT JOIN department ON employee.Department_ID = department.Department_ID
        LEFT JOIN office ON employee.Office_ID = office.Office_ID
        WHERE 1=1";
$params = [];
$types = "";
// Add department constraint
if (!empty($selected_department)) {
    $sql .= " AND Department_Name = ?";
    $params[] = $selected_department;
    $types .= "s";
}
// Add position constraint
if (!empty($selected_position)) {
    $sql .= " AND Position = ?";
    $params[] = $selected_position;
    $types .= "s";
}
// Add office constraint
if (!empty($selected_office)) {
    $sql .= " AND office.Office_Name = ?";
    $params[] = $selected_office;
    $types .= "s";
}
// Add hired date range constraints
if (!empty($selected_start)) {
    $selected_start = (new DateTime($selected_start))->format('Y-m-d');
    $sql .= " AND Hired_Date >= ?";
    $params[] = $selected_start;
    $types .= "s";
}
if (!empty($selected_end)) {
    $selected_end = (new DateTime($selected_end))->format('Y-m-d');
    $sql .= " AND Hired_Date <= ?";
    $params[] = $selected_end;
    $types .= "s";
}
// Add search constraint
if (!empty($search)) {
    $sql .= " AND (Employee_ID LIKE ? OR Employee_Name LIKE ? OR Position LIKE ? 
                   OR Department_Name LIKE ? OR office.Office_Name LIKE ? OR Email LIKE ? OR Hired_Date LIKE ?)";
    $searchTerm = "%" . $search . "%";
    $params = array_merge($params, array_fill(0, 7, $searchTerm));
    $types .= str_repeat("s", 7);
}
// Add pagination constraints
$sql .= " ORDER BY Employee_ID LIMIT ? OFFSET ?";
$params[] = $results_per_page;
$params[] = $offset;
$types .= "ii";
// Prepare and execute the query
$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}
if (!empty($params)) {
    call_user_func_array(array($stmt, 'bind_param'), array_merge(array($types), refValues($params)));
}
$stmt->execute();
$result = $stmt->get_result();


// Count total results for pagination
$count_sql = "SELECT COUNT(*) AS total FROM employee
              LEFT JOIN department ON employee.Department_ID = department.Department_ID
              LEFT JOIN office ON employee.Office_ID = office.Office_ID
              WHERE 1=1";
// Apply the same constraints for counting
$count_params = [];
$count_types = "";
// Add department constraint
if (!empty($selected_department)) {
    $count_sql .= " AND Department_Name = ?";
    $count_params[] = $selected_department;
    $count_types .= "s";
}
// Add position constraint
if (!empty($selected_position)) {
    $count_sql .= " AND Position = ?";
    $count_params[] = $selected_position;
    $count_types .= "s";
}
// Add office constraint
if (!empty($selected_office)) {
    $count_sql .= " AND office.Office_Name = ?";
    $count_params[] = $selected_office;
    $count_types .= "s";
}
// Add hired date range constraints
if (!empty($selected_start)) {
    $selected_start = (new DateTime($selected_start))->format('Y-m-d');
    $count_sql .= " AND Hired_Date >= ?";
    $count_params[] = $selected_start;
    $count_types .= "s";
}
if (!empty($selected_end)) {
    $selected_end = (new DateTime($selected_end))->format('Y-m-d');
    $count_sql .= " AND Hired_Date <= ?";
    $count_params[] = $selected_end;
    $count_types .= "s";
}
// Add search constraint
if (!empty($search)) {
    $count_sql .= " AND (Employee_ID LIKE ? OR Employee_Name LIKE ? OR Position LIKE ? 
                         OR Department_Name LIKE ? OR office.Office_Name LIKE ? OR Email LIKE ? OR Hired_Date LIKE ?)";
    $count_params = array_merge($count_params, array_fill(0, 7, $searchTerm));
    $count_types .= str_repeat("s", 7);
}
// Prepare and execute the query
$count_stmt = $conn->prepare($count_sql);
if (!$count_stmt) {
    die("SQL Error: " . $conn->error);
}
if (!empty($count_params)) {
    call_user_func_array(array($count_stmt, 'bind_param'), array_merge(array($count_types), refValues($count_params)));
}
$count_stmt->execute();
$count_result = $count_stmt->get_result();
$total_results = $count_result->fetch_assoc()['total'];
$total_pages = ceil($total_results / $results_per_page);
// Close statements and connection
$stmt->close();
$count_stmt->close();
$conn->close();

// Function for reference values
function refValues($arr) {
    if (strnatcmp(phpversion(), '5.3') >= 0) {
        $refs = [];
        foreach ($arr as $key => $value) {
            $refs[$key] = &$arr[$key];
        }
        return $refs;
    }
    return $arr;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Executive Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- Top Navigation Bar -->
    <nav class="navbar navbar-light bg-light">
        <div class="container">
            <span class="navbar-brand">Executive Dashboard</span>
            <div class="ml-auto">
                <a href="executive_birthday_card.php" class="btn btn-outline-primary">Birthday Card</a>
                <a href="executive_payroll_report.php" class="btn btn-outline-primary">Payroll Report</a>
                <a href="executive_leave_management_system.php" class="btn btn-outline-primary">Leave Management System</a>
                <a href="executive_promotion_history.php" class="btn btn-outline-primary">Promotion History</a>
                <!-- Employee Log Button -->
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="moreOptions" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Employee Log
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="moreOptions">
                    <a class="dropdown-item" href="executive_new_employee_log.php">New Employee Log</a>
                    <a class="dropdown-item" href="terminated_employee_log.php">Terminated Employee Log</a>
                </div>
                <a href="logout.php" class="btn btn-outline-danger">Sign Out</a>
            </div>
        </div>
    </nav>

    <!-- Employee Directory Main Page -->
    <div class="container mt-4">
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

        <h2 class="text-center">Employee Directory</h2>
        
        <!-- Search Bar -->
        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" id="search" name="search" class="form-control" 
                placeholder="Search by key words">
                <div class="input-group-append">
                    <button class="btn btn-primary" type="submit" id="searchButton">Search</button>
                    <?php if (isset($_GET['search']) && $_GET['search'] !== ''): ?>
                        <a href="?" class="btn btn-secondary ml-2">Clear Search</a>
                    <?php endif; ?>
                    <a href="executive_add_employee.php" class="btn btn-success ml-2">Add New Employee</a>
                </div>
            </div>
        </form>

        <!-- Filter Buttons -->
        <div class="filter-buttons d-flex justify-content-between align-items-center mb-4">
            <!-- Position Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownPosition" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Position: <?php echo isset($_GET['position']) ? htmlspecialchars($_GET['position']) : 'All'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownPosition">
                    <?php
                    // Define positions array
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
                    <!-- All -->
                    <a class="dropdown-item" href="?<?php echo http_build_query(array_merge($_GET, ['position' => ''])); ?>">All</a>
                    <!-- Specific Position Options -->
                    <?php foreach ($positions as $position): ?>
                        <a class="dropdown-item" href="?<?php echo http_build_query(array_merge($_GET, ['position' => $position])); ?>">
                            <?php echo $position; ?>
                        </a>
                    <?php endforeach; ?>                    
                </div>
            </div>

            <!-- Department Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownDepartment" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Department: <?php echo isset($_GET['department']) ? htmlspecialchars($_GET['department']) : 'All'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownDepartment">
                    <?php
                    // Define departments array
                    $departments = [
                        "Operations",
                        "Marketing",
                        "Executive",
                        "Technology",
                        "Finance"
                    ];
                    ?>
                    <!-- All -->
                    <a class="dropdown-item" href="?<?php echo http_build_query(array_merge($_GET, ['department' => ''])); ?>">All</a>
                    <!-- Specific Department Options -->
                    <?php foreach ($departments as $department): ?>
                        <a class="dropdown-item" href="?<?php echo http_build_query(array_merge($_GET, ['department' => $department])); ?>">
                            <?php echo $department; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- Office Location Filter -->
            <div class="dropdown mb-3">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownOffice" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    Office: <?php echo isset($_GET['office']) ? htmlspecialchars($_GET['office']) : 'All'; ?>
                </button>
                <div class="dropdown-menu" aria-labelledby="dropdownOffice">
                    <?php
                    // Define offices array
                    $offices = [
                        "England Central Distribution Centre",
                        "Scotland Distribution Centre",
                        "Lewis Building",
                        "England North Distribution Centre",
                        "Wales Distribution Centre",
                        "England South Distribution Centre",
                        "Kilburn Building",
                        "Northern Ireland Distribution Centre",
                        "Broadgate Tower"
                    ];
                    ?>
                    <!-- All -->
                    <a class="dropdown-item" href="?<?php echo http_build_query(array_merge($_GET, ['office' => ''])); ?>">All</a>
                    <!-- Specific Office Options -->
                    <?php foreach ($offices as $office): ?>
                        <a class="dropdown-item" href="?<?php echo http_build_query(array_merge($_GET, ['office' => $office])); ?>">
                            <?php echo $office; ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Hired Date Range Filter -->
            <div class="dropdown mb-3">
                <label for="hiredStartDate">Start Date:</label>
                <input type="date" id="hiredStartDate" name="hired_start" class="form-control mb-2"
                       onchange="updateHiredDateRange()" 
                       value="<?php echo isset($_GET['hired_start']) ? htmlspecialchars($_GET['hired_start']) : ''; ?>">
                <label for="hiredEndDate">End Date:</label>
                <input type="date" id="hiredEndDate" name="hired_end" class="form-control"
                       onchange="updateHiredDateRange()" 
                       value="<?php echo isset($_GET['hired_end']) ? htmlspecialchars($_GET['hired_end']) : ''; ?>">
            </div>
        </div>

        <!-- Employee Table -->
        <table class="table table-bordered">
            <!-- Attribute Title -->
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Hired Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <!-- Show Filtered Employee -->
            <tbody>
                <?php
                    // Display employees in table rows
                    if ($result->num_rows > 0) {
                        while ($row = $result->fetch_assoc()) {
                            // Display Data with Collapse Button
                            echo "<tr>
                                    <td>{$row['ID']}</td>
                                    <td>{$row['Employee_Name']}</td>
                                    <td>{$row['Position']}</td>
                                    <td>{$row['Department_Name']}</td>
                                    <td>{$row['Email']}</td>
                                    <td>{$row['Hired_Date']}</td>
                                    <td>
                                        <button class='btn btn-info view-details' data-id='{$row['ID']}'>
                                            View Details
                                        </button>
                                    </td>
                                  </tr>";
                            // Hidden row for details
                            echo "<tr id='details-{$row['ID']}' class='details-row' style='display:none;'>
                                  <td colspan='7'>Loading...</td>
                                  </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No results found</td></tr>";
                    }         
                ?>
            </tbody>
        </table>

        <!-- Pagination Bar -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <?php
                // Get all parameters
                $query_params = $_GET;

                // Page numbers to display
                $start = max(1, $page - 2); // Ensure start page is not less than 1
                $end = min($total_pages, $page + 2); // Ensure end page does not exceed total pages

                // 'First' Jump Button
                if ($page > 1): 
                    $query_params['page'] = 1;
                ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query($query_params); ?>" aria-label="First">
                            <span aria-hidden="true">« First</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <!-- 'Previous' Jump Button -->
                <?php if ($page > 1): 
                    $query_params['page'] = $page - 1;
                ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query($query_params); ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo; Previous</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <!-- Loop through the range of page numbers and display them -->
                <?php for ($i = $start; $i <= $end; $i++): 
                    $query_params['page'] = $i;
                ?>
                    <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                        <a class="page-link" href="?<?php echo http_build_query($query_params); ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>
                
                <!-- 'Next' Jump Button -->
                <?php if ($page < $total_pages): 
                    $query_params['page'] = $page + 1;
                ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query($query_params); ?>" aria-label="Next">
                            <span aria-hidden="true">Next &raquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
                
                <!-- 'Last' Jump Button -->
                <?php if ($page < $total_pages): 
                    $query_params['page'] = $total_pages;
                ?>
                    <li class="page-item">
                        <a class="page-link" href="?<?php echo http_build_query($query_params); ?>" aria-label="Last">
                            <span aria-hidden="true">Last »</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Show Employee Other Details
$(document).ready(function() {
    $(document).on('click', '.view-details',function(e) {
        e.preventDefault();
        
        // Get the employee ID
        var employeeId = $(this).data('id');
        
        // Toggle the details row
        var detailsRow = $('#details-' + employeeId);
        if (detailsRow.is(':visible')) {
            detailsRow.hide();
        } else {
            // If the details are not loaded yet, fetch them using AJAX
            $.ajax({
                url: 'executive_employee_details.php',
                type: 'GET',
                data: { id: employeeId },
                success: function(response) {
                    detailsRow.html(response);   // Insert the response HTML
                    detailsRow.show();  // Show the details row
                },
                error: function() {
                    detailsRow.html('<td>Error loading details</td>');
                    detailsRow.show();
                }
            });
        }
    });
});
// Select Hired Date Range
function updateHiredDateRange() {
        // Get the start and end hired date
        const startDate = document.getElementById('hiredStartDate').value;
        const endDate = document.getElementById('hiredEndDate').value;

        // Set parameters
        const params = new URLSearchParams(window.location.search);
        if (startDate) {
            params.set('hired_start', startDate);
        } else {
            params.delete('hired_start');
        }
        if (endDate) {
            params.set('hired_end', endDate);
        } else {
            params.delete('hired_end');
        }

        // Update URL and reload the page
        window.location.search = params.toString();
    }
</script>
