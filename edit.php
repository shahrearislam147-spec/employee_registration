<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'bn';

// Translations (same as register.php)
$translations = [
    'en' => [
        'page_title' => 'Edit Employee',
        'form_title' => 'Edit Employee Information',
        // ... (same keys as register, but we only need a few)
        'personal_info' => 'Personal Information',
        'first_name' => 'First Name',
        'last_name' => 'Last Name',
        'birth_date' => 'Date of Birth',
        'gender' => 'Gender',
        'male' => 'Male',
        'female' => 'Female',
        'other' => 'Other',
        'national_id' => 'National ID',
        'blood_group' => 'Blood Group',
        'image' => 'Photo',
        'current_image' => 'Current Photo',
        'contact_info' => 'Contact Information',
        'mobile' => 'Mobile Number',
        'mobile_note' => 'Must start with 01 and be 11 digits',
        'email' => 'Email',
        'current_address' => 'Current Address',
        'permanent_address' => 'Permanent Address',
        'job_info' => 'Job Information',
        'employee_id' => 'Employee ID',
        'designation' => 'Designation',
        'department' => 'Department',
        'select_dept' => 'Select Department',
        'it' => 'IT',
        'hr' => 'HR',
        'sales' => 'Sales',
        'marketing' => 'Marketing',
        'finance' => 'Finance',
        'admin' => 'Admin',
        'other_dept' => 'Other',
        'joining_date' => 'Joining Date',
        'job_type' => 'Job Type',
        'select_job' => 'Select Job Type',
        'full_time' => 'Full Time',
        'part_time' => 'Part Time',
        'contract' => 'Contract',
        'intern' => 'Intern',
        'salary' => 'Salary',
        'education_info' => 'Educational Qualification',
        'institution' => 'University / Institution',
        'update' => 'Update',
        'back' => 'Back',
        'language_switch' => 'বাংলা',
        'language_url' => 'bn',
    ],
    'bn' => [
        'page_title' => 'কর্মচারী তথ্য এডিট',
        'form_title' => 'কর্মচারী তথ্য এডিট করুন',
        'personal_info' => 'ব্যক্তিগত তথ্য',
        'first_name' => 'প্রথম নাম',
        'last_name' => 'শেষ নাম',
        'birth_date' => 'জন্ম তারিখ',
        'gender' => 'লিঙ্গ',
        'male' => 'পুরুষ',
        'female' => 'মহিলা',
        'other' => 'অন্যান্য',
        'national_id' => 'জাতীয় পরিচয় পত্র নম্বর',
        'blood_group' => 'রক্তের গ্রুপ',
        'image' => 'ছবি',
        'current_image' => 'বর্তমান ছবি',
        'contact_info' => 'যোগাযোগ তথ্য',
        'mobile' => 'মোবাইল নাম্বার',
        'mobile_note' => 'শুধুমাত্র ১১ ডিজিট, ০১ দিয়ে শুরু হতে হবে',
        'email' => 'ইমেইল',
        'current_address' => 'বর্তমান ঠিকানা',
        'permanent_address' => 'স্থায়ী ঠিকানা',
        'job_info' => 'চাকরি সংক্রান্ত তথ্য',
        'employee_id' => 'এমপ্লয়ি আইডি',
        'designation' => 'পদবী / পোস্ট',
        'department' => 'বিভাগ',
        'select_dept' => 'নির্বাচন করুন',
        'it' => 'আইটি',
        'hr' => 'এইচআর',
        'sales' => 'সেলস',
        'marketing' => 'মার্কেটিং',
        'finance' => 'ফিন্যান্স',
        'admin' => 'অ্যাডমিন',
        'other_dept' => 'অন্যান্য',
        'joining_date' => 'যোগদানের তারিখ',
        'job_type' => 'চাকরির ধরন',
        'select_job' => 'নির্বাচন করুন',
        'full_time' => 'পূর্ণকালীন',
        'part_time' => 'খণ্ডকালীন',
        'contract' => 'চুক্তিভিত্তিক',
        'intern' => 'ইন্টার্ন',
        'salary' => 'বেতন',
        'education_info' => 'শিক্ষাগত যোগ্যতা',
        'institution' => 'বিশ্ববিদ্যালয় / প্রতিষ্ঠান',
        'update' => 'আপডেট করুন',
        'back' => 'ফিরে যান',
        'language_switch' => 'English',
        'language_url' => 'en',
    ]
];

$t = $translations[$lang];

$conn = new mysqli("localhost", "root", "", "employee_db");
if ($conn->connect_error) die("সংযোগ ব্যর্থ: " . $conn->connect_error);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// আপডেট প্রসেস
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $birth_date = !empty($_POST['birth_date']) ? $_POST['birth_date'] : null;
    $gender = $_POST['gender'] ?? null;
    $national_id = trim($_POST['national_id'] ?? '');
    $blood_group = $_POST['blood_group'] ?? null;
    $mobile = trim($_POST['mobile']);
    $email = trim($_POST['email']);
    $current_address = trim($_POST['current_address'] ?? '');
    $permanent_address = trim($_POST['permanent_address'] ?? '');
    $employee_id = trim($_POST['employee_id']);
    $designation = trim($_POST['designation']);
    $department = $_POST['department'] ?? null;
    $joining_date = !empty($_POST['joining_date']) ? $_POST['joining_date'] : null;
    $job_type = $_POST['job_type'] ?? null;
    $salary = !empty($_POST['salary']) ? $_POST['salary'] : null;
    $education_institution = trim($_POST['education_institution'] ?? '');

    // মোবাইল ভ্যালিডেশন
    if (!preg_match('/^01[0-9]{9}$/', $mobile)) {
        $error = $lang == 'bn' ? 'মোবাইল নম্বর অবশ্যই ০১ দিয়ে শুরু হয়ে ১১ ডিজিট হতে হবে!' : 'Mobile number must start with 01 and be 11 digits!';
    } else {
        // ছবি আপলোড
        $image_path = $_POST['existing_image']; // keep old if no new upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            if (in_array($ext, $allowed)) {
                $upload_dir = 'uploads/';
                if (!file_exists($upload_dir)) mkdir($upload_dir, 0777, true);
                $new_filename = time() . '_' . uniqid() . '.' . $ext;
                $destination = $upload_dir . $new_filename;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    // পুরাতন ছবি ডিলিট
                    if (!empty($image_path) && file_exists($image_path)) {
                        unlink($image_path);
                    }
                    $image_path = $destination;
                }
            }
        }

        $stmt = $conn->prepare("UPDATE employees SET first_name=?, last_name=?, birth_date=?, gender=?, national_id=?, blood_group=?, image=?, mobile=?, email=?, current_address=?, permanent_address=?, employee_id=?, designation=?, department=?, joining_date=?, job_type=?, salary=?, education_institution=? WHERE id=?");
        $stmt->bind_param("ssssssssssssssssdsi", 
            $first_name, $last_name, $birth_date, $gender, $national_id, $blood_group, 
            $image_path, $mobile, $email, $current_address, $permanent_address, $employee_id, 
            $designation, $department, $joining_date, $job_type, $salary, $education_institution, $id
        );
        
        if ($stmt->execute()) {
            header("Location: view_employees.php?updated=1&lang=$lang");
            exit();
        } else {
            $error = "Update failed: " . $conn->error;
        }
        $stmt->close();
    }
}

// বিদ্যমান ডেটা লোড
$sql = "SELECT * FROM employees WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();

if (!$employee) {
    die("Employee not found!");
}
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['page_title']; ?></title>
    <style>
        /* Same styling as register.php */
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        .container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 40px;
            position: relative;
        }
        .lang-switch {
            position: absolute;
            top: 20px;
            right: 30px;
        }
        .lang-switch a {
            padding: 8px 16px;
            background: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 20px;
        }
        h2 {
            text-align: center;
            margin-bottom: 30px;
        }
        .section-title {
            font-size: 22px;
            font-weight: 600;
            color: #495057;
            margin: 30px 0 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
        }
        .btn-update {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            margin-top: 20px;
        }
        .btn-back {
            display: inline-block;
            margin-top: 20px;
            color: #667eea;
            text-decoration: none;
        }
        .error {
            color: red;
            margin-bottom: 15px;
        }
        .note {
            font-size: 13px;
            color: #6c757d;
        }
        .current-image {
            max-width: 150px;
            max-height: 150px;
            border-radius: 5px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="lang-switch">
            <a href="?id=<?php echo $id; ?>&lang=<?php echo $t['language_url']; ?>"><?php echo $t['language_switch']; ?></a>
        </div>

        <h2><?php echo $t['form_title']; ?></h2>
        
        <?php if(isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="existing_image" value="<?php echo $employee['image']; ?>">

            <!-- Personal Info -->
            <div class="section-title"><?php echo $t['personal_info']; ?></div>
            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['first_name']; ?></label>
                    <input type="text" name="first_name" value="<?php echo htmlspecialchars($employee['first_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label><?php echo $t['last_name']; ?></label>
                    <input type="text" name="last_name" value="<?php echo htmlspecialchars($employee['last_name']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['birth_date']; ?></label>
                    <input type="date" name="birth_date" value="<?php echo $employee['birth_date']; ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $t['gender']; ?></label>
                    <select name="gender">
                        <option value=""><?php echo $t['select_dept']; ?></option>
                        <option value="Male" <?php echo $employee['gender']=='Male'?'selected':''; ?>><?php echo $t['male']; ?></option>
                        <option value="Female" <?php echo $employee['gender']=='Female'?'selected':''; ?>><?php echo $t['female']; ?></option>
                        <option value="Other" <?php echo $employee['gender']=='Other'?'selected':''; ?>><?php echo $t['other']; ?></option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['national_id']; ?></label>
                    <input type="text" name="national_id" value="<?php echo htmlspecialchars($employee['national_id']); ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $t['blood_group']; ?></label>
                    <select name="blood_group">
                        <option value=""><?php echo $t['select_dept']; ?></option>
                        <?php
                        $blood_groups = ['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'];
                        foreach($blood_groups as $bg) {
                            $selected = ($employee['blood_group'] == $bg) ? 'selected' : '';
                            echo "<option value='$bg' $selected>$bg</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label><?php echo $t['image']; ?></label>
                <?php if($employee['image'] && file_exists($employee['image'])): ?>
                    <div><img src="<?php echo $employee['image']; ?>" class="current-image"></div>
                    <div><small><?php echo $t['current_image']; ?></small></div>
                <?php endif; ?>
                <input type="file" name="image" accept="image/*">
            </div>

            <!-- Contact Info -->
            <div class="section-title"><?php echo $t['contact_info']; ?></div>
            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['mobile']; ?></label>
                    <input type="text" name="mobile" value="<?php echo htmlspecialchars($employee['mobile']); ?>" required>
                    <div class="note"><?php echo $t['mobile_note']; ?></div>
                </div>
                <div class="form-group">
                    <label><?php echo $t['email']; ?></label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($employee['email']); ?>" required>
                </div>
            </div>

            <div class="form-group">
                <label><?php echo $t['current_address']; ?></label>
                <textarea name="current_address" rows="2"><?php echo htmlspecialchars($employee['current_address']); ?></textarea>
            </div>

            <div class="form-group">
                <label><?php echo $t['permanent_address']; ?></label>
                <textarea name="permanent_address" rows="2"><?php echo htmlspecialchars($employee['permanent_address']); ?></textarea>
            </div>

            <!-- Job Info -->
            <div class="section-title"><?php echo $t['job_info']; ?></div>
            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['employee_id']; ?></label>
                    <input type="text" name="employee_id" value="<?php echo htmlspecialchars($employee['employee_id']); ?>" required>
                </div>
                <div class="form-group">
                    <label><?php echo $t['designation']; ?></label>
                    <input type="text" name="designation" value="<?php echo htmlspecialchars($employee['designation']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['department']; ?></label>
                    <select name="department" required>
                        <option value=""><?php echo $t['select_dept']; ?></option>
                        <option value="IT" <?php echo $employee['department']=='IT'?'selected':''; ?>><?php echo $t['it']; ?></option>
                        <option value="HR" <?php echo $employee['department']=='HR'?'selected':''; ?>><?php echo $t['hr']; ?></option>
                        <option value="Sales" <?php echo $employee['department']=='Sales'?'selected':''; ?>><?php echo $t['sales']; ?></option>
                        <option value="Marketing" <?php echo $employee['department']=='Marketing'?'selected':''; ?>><?php echo $t['marketing']; ?></option>
                        <option value="Finance" <?php echo $employee['department']=='Finance'?'selected':''; ?>><?php echo $t['finance']; ?></option>
                        <option value="Admin" <?php echo $employee['department']=='Admin'?'selected':''; ?>><?php echo $t['admin']; ?></option>
                        <option value="Other" <?php echo $employee['department']=='Other'?'selected':''; ?>><?php echo $t['other_dept']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label><?php echo $t['joining_date']; ?></label>
                    <input type="date" name="joining_date" value="<?php echo $employee['joining_date']; ?>">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['job_type']; ?></label>
                    <select name="job_type">
                        <option value=""><?php echo $t['select_job']; ?></option>
                        <option value="Full Time" <?php echo $employee['job_type']=='Full Time'?'selected':''; ?>><?php echo $t['full_time']; ?></option>
                        <option value="Part Time" <?php echo $employee['job_type']=='Part Time'?'selected':''; ?>><?php echo $t['part_time']; ?></option>
                        <option value="Contract" <?php echo $employee['job_type']=='Contract'?'selected':''; ?>><?php echo $t['contract']; ?></option>
                        <option value="Intern" <?php echo $employee['job_type']=='Intern'?'selected':''; ?>><?php echo $t['intern']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label><?php echo $t['salary']; ?></label>
                    <input type="number" name="salary" step="0.01" value="<?php echo $employee['salary']; ?>">
                </div>
            </div>

            <!-- Education -->
            <div class="section-title"><?php echo $t['education_info']; ?></div>
            <div class="form-group">
                <label><?php echo $t['institution']; ?></label>
                <input type="text" name="education_institution" value="<?php echo htmlspecialchars($employee['education_institution']); ?>">
            </div>

            <button type="submit" class="btn-update"><?php echo $t['update']; ?></button>
            <a href="view_employees.php?lang=<?php echo $lang; ?>" class="btn-back">← <?php echo $t['back']; ?></a>
        </form>
    </div>
</body>
</html>
<?php $conn->close(); ?>