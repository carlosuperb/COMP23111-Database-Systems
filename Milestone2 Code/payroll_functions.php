<?php
function fetchPayrollData($conn, $department, $position, $range) {
    $sql = "SELECT 
                Employee_ID, 
                Employee_Name, 
                Department_Name AS Department, 
                Position, 
                Salary, 
                200 AS bonuses, 
                300 AS incentives,
                200 AS allowance,
                (200 + 300 + 
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 1 THEN 200
                    WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 2 THEN 500
                    WHEN TIMESTAMPDIFF(YEAR, Hired_Date, CURDATE()) < 5 THEN 800
                    ELSE 1200
                END) AS rewardings,
                (Salary * 0.0075) AS medicalInsurance,
                (Salary * 0.04) AS pension,
                (CASE 
                    WHEN Salary > 125140 THEN 
                        (Salary - 125140) * 0.45 + (125140 - 50270) * 0.40 + (50270 - 12570) * 0.20
                    WHEN Salary > 50270 THEN 
                        (Salary - 50270) * 0.40 + (50270 - 12570) * 0.20
                    WHEN Salary > 12570 THEN 
                        (Salary - 12570) * 0.20
                    ELSE 0
                END) AS tax,
                (Salary * 0.0075 + Salary * 0.04 + 
                CASE 
                    WHEN Salary > 125140 THEN 
                        (Salary - 125140) * 0.45 + (125140 - 50270) * 0.40 + (50270 - 12570) * 0.20
                    WHEN Salary > 50270 THEN 
                        (Salary - 50270) * 0.40 + (50270 - 12570) * 0.20
                    WHEN Salary > 12570 THEN 
                        (Salary - 12570) * 0.20
                    ELSE 0
                END) AS deductions,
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
    if (!empty($department)) {
        $sql .= " AND Department_Name = ?";
        $params[] = $department;
        $types .= "s";
    }
    if (!empty($position)) {
        $sql .= " AND Position = ?";
        $params[] = $position;
        $types .= "s";
    }
    if (!empty($range)) {
        if ($range === '0-20000') {
            $sql .= " HAVING Total BETWEEN 0 AND 20000";
        } elseif ($range === '20001-50000') {
            $sql .= " HAVING Total BETWEEN 20001 AND 50000";
        } elseif ($range === '50001-100000') {
            $sql .= " HAVING Total BETWEEN 50001 AND 100000";
        } elseif ($range === '100001+') {
            $sql .= " HAVING Total > 100001";
        }
    }
    $sql .= " ORDER BY Employee_ID";

    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        die("SQL Prepare Error: " . $conn->error);
    }

    if (!empty($params)) {
        call_user_func_array(
            array($stmt, 'bind_param'),
            array_merge(array($types), refValues($params))
        );
    }
    $stmt->execute();
    return $stmt->get_result();
}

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
