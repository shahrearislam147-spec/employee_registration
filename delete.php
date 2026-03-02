<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'bn');

$conn = new mysqli("localhost", "root", "", "employee_db");
if ($conn->connect_error) die("সংযোগ ব্যর্থ: " . $conn->connect_error);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// আগে ছবি ডিলিট
$result = $conn->query("SELECT image FROM employees WHERE id = $id");
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    if ($row['image'] && file_exists($row['image'])) {
        unlink($row['image']);
    }
}

$stmt = $conn->prepare("DELETE FROM employees WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: view_employees.php?deleted=1&lang=$lang");
} else {
    echo "Delete failed: " . $conn->error;
}

$stmt->close();
$conn->close();
?>