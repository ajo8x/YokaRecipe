<?php
$host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'yokarecipe';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $db_user, $db_pass, $db_name);
    $conn->set_charset("utf8mb4");
} catch (Exception $e) {
    die("Database connection failed: " . $e->getMessage());
}

function run_query(string $sql, array $params = []) {
    global $conn;
    
    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) return false;

        if (!empty($params)) {
            $types = '';
            foreach ($params as $param) {
                if (is_int($param)) $types .= 'i';
                elseif (is_float($param)) $types .= 'd';
                else $types .= 's';
            }
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        $result = $stmt->get_result();
        return $result !== false ? $result : true; 
        
    } catch (Exception $e) {
        return false;
    }
}
?>