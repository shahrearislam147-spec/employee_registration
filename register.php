<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

// ভাষা নির্ধারণ
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'bn'; // default বাংলা

// ভাষা অনুবাদ অ্যারে
$translations = [
    'en' => [
        'page_title' => 'Employee Registration',
        'form_title' => 'Employee Registration Form',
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
        'submit' => 'Register',
        'view_all' => 'View All Employees',
        'help' => 'Help',
        'success_msg' => '✅ Registration successful!',
        'duplicate_msg' => '⚠️ This email or employee ID already exists!',
        'mobile_invalid_msg' => '❌ Mobile number must start with 01 and be 11 digits!',
        'error_msg' => '❌ Error occurred, please try again!',
        'language_switch' => 'বাংলা',
        'language_url' => 'bn',
    ],
    'bn' => [
        'page_title' => 'কর্মচারী নিবন্ধন',
        'form_title' => 'কর্মচারী নিবন্ধন ফর্ম',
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
        'submit' => 'নিবন্ধন করুন',
        'view_all' => 'সকল কর্মচারী দেখুন',
        'help' => 'সাহায্য',
        'success_msg' => '✅ নিবন্ধন সফল হয়েছে!',
        'duplicate_msg' => '⚠️ এই ইমেইল বা এমপ্লয়ি আইডি আগে নিবন্ধিত হয়েছে!',
        'mobile_invalid_msg' => '❌ মোবাইল নম্বর অবশ্যই ০১ দিয়ে শুরু হয়ে ১১ ডিজিট হতে হবে!',
        'error_msg' => '❌ ত্রুটি হয়েছে, আবার চেষ্টা করুন!',
        'language_switch' => 'English',
        'language_url' => 'en',
    ]
];

$t = $translations[$lang];
?>

<!DOCTYPE html>
<html lang="<?php echo $lang; ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $t['page_title']; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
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
            font-weight: 500;
            transition: all 0.3s;
        }
        .lang-switch a:hover {
            background: #667eea;
            color: white;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 32px;
        }
        h2:after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            margin: 10px auto 0;
            border-radius: 2px;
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
            color: #555;
            font-weight: 500;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            font-family: 'Segoe UI', sans-serif;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 20px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.5);
        }
        .footer-links {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }
        .footer-links a {
            color: #667eea;
            text-decoration: none;
            margin: 0 15px;
            font-size: 16px;
        }
        .footer-links a:hover {
            text-decoration: underline;
        }
        .message {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 16px;
        }
        .success-message {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .error-message {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .required:after {
            content: " *";
            color: red;
        }
        .note {
            font-size: 13px;
            color: #6c757d;
            margin-top: 5px;
        }
        .image-preview {
            max-width: 150px;
            max-height: 150px;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="lang-switch">
            <a href="?lang=<?php echo $t['language_url']; ?>"><?php echo $t['language_switch']; ?></a>
        </div>

        <h2><?php echo $t['form_title']; ?></h2>
        
        <?php
        if(isset($_GET['msg'])) {
            $msg_class = '';
            $msg_text = '';
            if($_GET['msg'] == 'success') {
                $msg_class = 'success-message';
                $msg_text = $t['success_msg'];
            } elseif($_GET['msg'] == 'duplicate') {
                $msg_class = 'error-message';
                $msg_text = $t['duplicate_msg'];
            } elseif($_GET['msg'] == 'mobile_invalid') {
                $msg_class = 'error-message';
                $msg_text = $t['mobile_invalid_msg'];
            } elseif($_GET['msg'] == 'error') {
                $msg_class = 'error-message';
                $msg_text = $t['error_msg'] . (isset($_GET['err']) ? ' ' . htmlspecialchars($_GET['err']) : '');
            }
            if($msg_text) {
                echo "<div class='message $msg_class'>$msg_text</div>";
            }
        }
        ?>

        <form action="insert.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="lang" value="<?php echo $lang; ?>">

            <!-- Personal Information -->
            <div class="section-title"><?php echo $t['personal_info']; ?></div>
            <div class="form-row">
                <div class="form-group">
                    <label class="required"><?php echo $t['first_name']; ?></label>
                    <input type="text" name="first_name" placeholder="<?php echo $t['first_name']; ?>" required>
                </div>
                <div class="form-group">
                    <label class="required"><?php echo $t['last_name']; ?></label>
                    <input type="text" name="last_name" placeholder="<?php echo $t['last_name']; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['birth_date']; ?></label>
                    <input type="date" name="birth_date">
                </div>
                <div class="form-group">
                    <label><?php echo $t['gender']; ?></label>
                    <select name="gender">
                        <option value=""><?php echo $t['select_dept']; ?></option>
                        <option value="Male"><?php echo $t['male']; ?></option>
                        <option value="Female"><?php echo $t['female']; ?></option>
                        <option value="Other"><?php echo $t['other']; ?></option>
                    </select>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['national_id']; ?></label>
                    <input type="text" name="national_id" placeholder="<?php echo $t['national_id']; ?>">
                </div>
                <div class="form-group">
                    <label><?php echo $t['blood_group']; ?></label>
                    <select name="blood_group">
                        <option value=""><?php echo $t['select_dept']; ?></option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label><?php echo $t['image']; ?></label>
                <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
                <div class="image-preview" id="imagePreview"></div>
            </div>

            <!-- Contact Information -->
            <div class="section-title"><?php echo $t['contact_info']; ?></div>
            <div class="form-row">
                <div class="form-group">
                    <label class="required"><?php echo $t['mobile']; ?></label>
                    <input type="text" name="mobile" placeholder="01XXXXXXXXX" required>
                    <div class="note"><?php echo $t['mobile_note']; ?></div>
                </div>
                <div class="form-group">
                    <label class="required"><?php echo $t['email']; ?></label>
                    <input type="email" name="email" placeholder="example@domain.com" required>
                </div>
            </div>

            <div class="form-group">
                <label><?php echo $t['current_address']; ?></label>
                <textarea name="current_address" rows="2" placeholder="<?php echo $t['current_address']; ?>"></textarea>
            </div>

            <div class="form-group">
                <label><?php echo $t['permanent_address']; ?></label>
                <textarea name="permanent_address" rows="2" placeholder="<?php echo $t['permanent_address']; ?>"></textarea>
            </div>

            <!-- Job Information -->
            <div class="section-title"><?php echo $t['job_info']; ?></div>
            <div class="form-row">
                <div class="form-group">
                    <label class="required"><?php echo $t['employee_id']; ?></label>
                    <input type="text" name="employee_id" placeholder="EMP001" required>
                </div>
                <div class="form-group">
                    <label class="required"><?php echo $t['designation']; ?></label>
                    <input type="text" name="designation" placeholder="<?php echo $t['designation']; ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="required"><?php echo $t['department']; ?></label>
                    <select name="department" required>
                        <option value=""><?php echo $t['select_dept']; ?></option>
                        <option value="IT"><?php echo $t['it']; ?></option>
                        <option value="HR"><?php echo $t['hr']; ?></option>
                        <option value="Sales"><?php echo $t['sales']; ?></option>
                        <option value="Marketing"><?php echo $t['marketing']; ?></option>
                        <option value="Finance"><?php echo $t['finance']; ?></option>
                        <option value="Admin"><?php echo $t['admin']; ?></option>
                        <option value="Other"><?php echo $t['other_dept']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label><?php echo $t['joining_date']; ?></label>
                    <input type="date" name="joining_date">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label><?php echo $t['job_type']; ?></label>
                    <select name="job_type">
                        <option value=""><?php echo $t['select_job']; ?></option>
                        <option value="Full Time"><?php echo $t['full_time']; ?></option>
                        <option value="Part Time"><?php echo $t['part_time']; ?></option>
                        <option value="Contract"><?php echo $t['contract']; ?></option>
                        <option value="Intern"><?php echo $t['intern']; ?></option>
                    </select>
                </div>
                <div class="form-group">
                    <label><?php echo $t['salary']; ?></label>
                    <input type="number" name="salary" step="0.01" placeholder="<?php echo $t['salary']; ?>">
                </div>
            </div>

            <!-- Educational Qualification -->
            <div class="section-title"><?php echo $t['education_info']; ?></div>
            <div class="form-group">
                <label><?php echo $t['institution']; ?></label>
                <input type="text" name="education_institution" placeholder="<?php echo $t['institution']; ?>">
            </div>

            <button type="submit" class="btn-submit"><?php echo $t['submit']; ?></button>
        </form>

        <div class="footer-links">
            <a href="view_employees.php<?php echo $lang != 'bn' ? '?lang='.$lang : ''; ?>"><?php echo $t['view_all']; ?></a>
            <a href="#"><?php echo $t['help']; ?></a>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                const preview = document.getElementById('imagePreview');
                preview.innerHTML = '<img src="' + reader.result + '" style="max-width:150px; max-height:150px; border-radius:5px;">';
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>