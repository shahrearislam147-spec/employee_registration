<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

$lang = $_POST['lang'] ?? ($_SESSION['lang'] ?? 'bn');

$conn = new mysqli("localhost", "root", "", "employee_db");
if ($conn->connect_error) {
    die("সংযোগ ব্যর্থ: " . $conn->connect_error);
}

// ছবি আপলোড
$image_path = '';
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif'];
    $filename = $_FILES['image']['name'];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    if (in_array($ext, $allowed)) {
        $upload_dir = 'uploads/';
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        $new_filename = time() . '_' . uniqid() . '.' . $ext;
        $destination = $upload_dir . $new_filename;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
            $image_path = $destination;
        }
    }
}

// ফর্ম ডেটা
$first_name = trim($_POST['first_name'] ?? '');
$last_name = trim($_POST['last_name'] ?? '');
$birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : null;
$gender = $_POST['gender'] ?? null;
$national_id = trim($_POST['national_id'] ?? '');
$blood_group = $_POST['blood_group'] ?? null;
$mobile = trim($_POST['mobile'] ?? '');
$email = trim($_POST['email'] ?? '');
$current_address = trim($_POST['current_address'] ?? '');
$permanent_address = trim($_POST['permanent_address'] ?? '');
$employee_id = trim($_POST['employee_id'] ?? '');
$designation = trim($_POST['designation'] ?? '');
$department = $_POST['department'] ?? null;
$joining_date = !empty($_POST['joining_date']) ? $_POST['joining_date'] : null;
$job_type = $_POST['job_type'] ?? null;
$salary = !empty($_POST['salary']) ? $_POST['salary'] : null;
$education_institution = trim($_POST['education_institution'] ?? '');

// মোবাইল ভ্যালিডেশন
if (!preg_match('/^01[0-9]{9}$/', $mobile)) {
    header("Location: register.php?msg=mobile_invalid&lang=$lang");
    exit();
}

// Prepared Statement
$stmt = $conn->prepare("INSERT INTO employees (first_name, last_name, birth_date, gender, national_id, blood_group, image, mobile, email, current_address, permanent_address, employee_id, designation, department, joining_date, job_type, salary, education_institution) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssssssssssds", 
    $first_name, $last_name, $birth_date, $gender, $national_id, $blood_group, 
    $image_path, $mobile, $email, $current_address, $permanent_address, $employee_id, 
    $designation, $department, $joining_date, $job_type, $salary, $education_institution
);

if ($stmt->execute()) {
    header("Location: register.php?msg=success&lang=$lang");
    exit();
} else {
    if ($conn->errno == 1062) {
        header("Location: register.php?msg=duplicate&lang=$lang");
        exit();
    } else {
        header("Location: register.php?msg=error&err=" . urlencode($conn->error) . "&lang=$lang");
        exit();
    }
}

$stmt->close();
$conn->close();
?>