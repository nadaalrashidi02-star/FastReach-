<?php
ini_set('memory_limit', '1G'); // ازيد الميموري ليميت

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "FastReach";

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($servername, $username, $password, $dbname);
    $conn->set_charset("utf8mb4");

} catch (mysqli_sql_exception $e) {
    // التعامل مع الخطأ
    echo "Connection failed: " . $e->getMessage();
    exit();
}
?>
