<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$lang = $_GET['lang'] ?? ($_SESSION['lang'] ?? 'bn');

$conn = new mysqli("localhost", "root", "", "employee_db");
if ($conn->connect_error) die("সংযোগ ব্যর্থ: " . $conn->connect_error);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename=employees_'.date('Y-m-d').'.csv');

$output = fopen('php://output', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM

if ($lang == 'bn') {
    fputcsv($output, ['আইডি', 'এমপ্লয়ি আইডি', 'নাম', 'ইমেইল', 'মোবাইল', 'পদবী', 'বিভাগ', 'চাকরির ধরন', 'জয়েনিং ডেট', 'বেতন', 'জাতীয় আইডি', 'রক্তের গ্রুপ', 'লিঙ্গ', 'জন্ম তারিখ', 'বর্তমান ঠিকানা', 'স্থায়ী ঠিকানা', 'শিক্ষা প্রতিষ্ঠান', 'ছবি', 'নিবন্ধনের তারিখ']);
} else {
    fputcsv($output, ['ID', 'Employee ID', 'Name', 'Email', 'Mobile', 'Designation', 'Department', 'Job Type', 'Joining Date', 'Salary', 'National ID', 'Blood Group', 'Gender', 'Birth Date', 'Current Address', 'Permanent Address', 'Institution', 'Image', 'Created At']);
}

$sql = "SELECT id, employee_id, CONCAT(first_name, ' ', last_name) as full_name, email, mobile, designation, department, job_type, joining_date, salary, national_id, blood_group, gender, birth_date, current_address, permanent_address, education_institution, image, created_at FROM employees ORDER BY created_at DESC";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
$conn->close();
?>