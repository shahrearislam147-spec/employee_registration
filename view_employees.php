<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: text/html; charset=utf-8');

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = $_GET['lang'];
}
$lang = $_SESSION['lang'] ?? 'bn';

// Translations
$translations = [
    'en' => [
        'page_title' => 'Employee List',
        'title' => 'Employee List',
        'total' => 'Total',
        'search' => 'Search by name, email or employee ID...',
        'export' => 'CSV Export',
        'add_new' => 'Add New',
        'image' => 'Photo',
        'id' => 'ID',
        'emp_id' => 'Emp ID',
        'name' => 'Name',
        'email' => 'Email',
        'mobile' => 'Mobile',
        'designation' => 'Designation',
        'department' => 'Department',
        'job_type' => 'Job Type',
        'joining_date' => 'Joining',
        'salary' => 'Salary',
        'national_id' => 'National ID',
        'blood_group' => 'Blood Group',
        'gender' => 'Gender',
        'birth_date' => 'Birth Date',
        'current_address' => 'Current Address',
        'permanent_address' => 'Permanent Address',
        'institution' => 'Institution',
        'action' => 'Action',
        'no_data' => 'No employees found',
        'previous' => 'Previous',
        'next' => 'Next',
        'language_switch' => 'বাংলা',
        'language_url' => 'bn',
    ],
    'bn' => [
        'page_title' => 'কর্মচারী তালিকা',
        'title' => 'কর্মচারী তালিকা',
        'total' => 'মোট',
        'search' => 'নাম, ইমেইল বা এমপ্লয়ি আইডি...',
        'export' => 'CSV এক্সপোর্ট',
        'add_new' => 'নতুন যোগ করুন',
        'image' => 'ছবি',
        'id' => 'আইডি',
        'emp_id' => 'এমপ্লয়ি আইডি',
        'name' => 'নাম',
        'email' => 'ইমেইল',
        'mobile' => 'মোবাইল',
        'designation' => 'পদবী',
        'department' => 'বিভাগ',
        'job_type' => 'চাকরির ধরন',
        'joining_date' => 'জয়েনিং',
        'salary' => 'বেতন',
        'national_id' => 'জাতীয় আইডি',
        'blood_group' => 'রক্তের গ্রুপ',
        'gender' => 'লিঙ্গ',
        'birth_date' => 'জন্ম তারিখ',
        'current_address' => 'বর্তমান ঠিকানা',
        'permanent_address' => 'স্থায়ী ঠিকানা',
        'institution' => 'প্রতিষ্ঠান',
        'action' => 'অ্যাকশন',
        'no_data' => 'কোনো কর্মচারী নিবন্ধিত নেই',
        'previous' => 'পূর্ববর্তী',
        'next' => 'পরবর্তী',
        'language_switch' => 'English',
        'language_url' => 'en',
    ]
];

$t = $translations[$lang];

$conn = new mysqli("localhost", "root", "", "employee_db");
if ($conn->connect_error) die("সংযোগ ব্যর্থ: " . $conn->connect_error);

$search = isset($_GET['search']) ? $_GET['search'] : '';
$search_term = "%$search%";

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = 10;
$offset = ($page - 1) * $limit;

$count_sql = "SELECT COUNT(*) as total FROM employees WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR employee_id LIKE ?";
$count_stmt = $conn->prepare($count_sql);
$count_stmt->bind_param("ssss", $search_term, $search_term, $search_term, $search_term);
$count_stmt->execute();
$total_records = $count_stmt->get_result()->fetch_assoc()['total'];
$total_pages = ceil($total_records / $limit);

$sql = "SELECT * FROM employees WHERE first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR employee_id LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssii", $search_term, $search_term, $search_term, $search_term, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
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
            font-family: 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            padding: 30px;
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
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 32px;
        }
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }
        .total-count {
            background: #17a2b8;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
        }
        .search-box {
            display: flex;
            gap: 10px;
            flex: 1;
            max-width: 400px;
        }
        .search-box input {
            flex: 1;
            padding: 10px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
        }
        .search-box button {
            padding: 10px 20px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .export-btn, .add-btn {
            padding: 10px 20px;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }
        .export-btn { background: #28a745; }
        .add-btn { background: #007bff; }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            overflow-x: auto;
            display: block;
        }
        th {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 12px;
            white-space: nowrap;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
            vertical-align: middle;
        }
        tr:hover { background: #f5f5f5; }
        .employee-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
        .action-btns { display: flex; gap: 5px; }
        .edit-btn, .delete-btn {
            padding: 5px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            font-size: 12px;
        }
        .edit-btn { background: #ffc107; color: #333; }
        .delete-btn { background: #dc3545; }
        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 30px;
            flex-wrap: wrap;
        }
        .pagination a {
            padding: 8px 15px;
            background: #f0f0f0;
            color: #333;
            text-decoration: none;
            border-radius: 5px;
        }
        .pagination a.active {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="lang-switch">
            <a href="?lang=<?php echo $t['language_url']; ?><?php echo $search ? '&search='.urlencode($search) : ''; ?>"><?php echo $t['language_switch']; ?></a>
        </div>

        <h2><?php echo $t['title']; ?></h2>

        <div class="header-actions">
            <div class="total-count"><?php echo $t['total']; ?>: <?php echo $total_records; ?></div>
            
            <form method="GET" class="search-box">
                <input type="text" name="search" placeholder="<?php echo $t['search']; ?>" value="<?php echo htmlspecialchars($search); ?>">
                <input type="hidden" name="lang" value="<?php echo $lang; ?>">
                <button type="submit">🔍</button>
            </form>

            <div>
                <a href="export_csv.php?lang=<?php echo $lang; ?>" class="export-btn">📥 <?php echo $t['export']; ?></a>
                <a href="register.php?lang=<?php echo $lang; ?>" class="add-btn">➕ <?php echo $t['add_new']; ?></a>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th><?php echo $t['image']; ?></th>
                    <th><?php echo $t['id']; ?></th>
                    <th><?php echo $t['emp_id']; ?></th>
                    <th><?php echo $t['name']; ?></th>
                    <th><?php echo $t['email']; ?></th>
                    <th><?php echo $t['mobile']; ?></th>
                    <th><?php echo $t['designation']; ?></th>
                    <th><?php echo $t['department']; ?></th>
                    <th><?php echo $t['job_type']; ?></th>
                    <th><?php echo $t['joining_date']; ?></th>
                    <th><?php echo $t['salary']; ?></th>
                    <th><?php echo $t['national_id']; ?></th>
                    <th><?php echo $t['blood_group']; ?></th>
                    <th><?php echo $t['gender']; ?></th>
                    <th><?php echo $t['birth_date']; ?></th>
                    <th><?php echo $t['current_address']; ?></th>
                    <th><?php echo $t['permanent_address']; ?></th>
                    <th><?php echo $t['institution']; ?></th>
                    <th><?php echo $t['action']; ?></th>
                </tr>
            </thead>
            <tbody>
                <?php if ($result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>
                                <?php if($row['image'] && file_exists($row['image'])): ?>
                                    <img src="<?php echo $row['image']; ?>" class="employee-img">
                                <?php else: ?>
                                    <div style="width:50px;height:50px;background:#ddd;border-radius:50%;display:flex;align-items:center;justify-content:center;">📷</div>
                                <?php endif; ?>
                            </td>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><?php echo htmlspecialchars($row['employee_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['first_name'] . ' ' . $row['last_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['email']); ?></td>
                            <td><?php echo htmlspecialchars($row['mobile']); ?></td>
                            <td><?php echo htmlspecialchars($row['designation']); ?></td>
                            <td><?php echo htmlspecialchars($row['department']); ?></td>
                            <td><?php echo htmlspecialchars($row['job_type']); ?></td>
                            <td><?php echo $row['joining_date']; ?></td>
                            <td><?php echo $row['salary'] ? number_format($row['salary'], 2) : '—'; ?></td>
                            <td><?php echo htmlspecialchars($row['national_id']); ?></td>
                            <td><?php echo $row['blood_group']; ?></td>
                            <td><?php echo $row['gender']; ?></td>
                            <td><?php echo $row['birth_date']; ?></td>
                            <td><?php echo htmlspecialchars($row['current_address']); ?></td>
                            <td><?php echo htmlspecialchars($row['permanent_address']); ?></td>
                            <td><?php echo htmlspecialchars($row['education_institution']); ?></td>
                            <td>
                                <div class="action-btns">
                                    <a href="edit.php?id=<?php echo $row['id']; ?>&lang=<?php echo $lang; ?>" class="edit-btn">✏️</a>
                                    <a href="delete.php?id=<?php echo $row['id']; ?>&lang=<?php echo $lang; ?>" class="delete-btn" onclick="return confirm('<?php echo $lang=='bn'?'নিশ্চিত?':'Are you sure?'; ?>')">🗑️</a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="19" style="text-align:center;padding:40px;">❌ <?php echo $t['no_data']; ?></td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <?php if($total_pages > 1): ?>
            <div class="pagination">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&lang=<?php echo $lang; ?>">« <?php echo $t['previous']; ?></a>
                <?php endif; ?>
                <?php for($i=1; $i<=$total_pages; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&lang=<?php echo $lang; ?>" class="<?php echo $i==$page?'active':''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                <?php if($page < $total_pages): ?>
                    <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&lang=<?php echo $lang; ?>"><?php echo $t['next']; ?> »</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>