<?php
 $con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = mysqli_real_escape_string($con, trim($_POST['first_name'] ?? ''));
    $last_name  = mysqli_real_escape_string($con, trim($_POST['last_name'] ?? ''));
    $email      = mysqli_real_escape_string($con, trim($_POST['email'] ?? ''));
    $phone      = mysqli_real_escape_string($con, trim($_POST['phone'] ?? ''));
    $address    = mysqli_real_escape_string($con, trim($_POST['address'] ?? ''));
    $password   = $_POST['password'] ?? '123456';

    if ($first_name === '' || $email === '') {
        $error = 'يرجى إدخال الاسم الأول والبريد الإلكتروني.';
    } else {
        $display_name = trim($first_name . ' ' . $last_name);
        $password_hash = password_hash($password !== '' ? $password : '123456', PASSWORD_DEFAULT);
  // 1. فحص هل البريد الإلكتروني موجود مسبقاً في جدول users
$check_email = mysqli_query($con, "SELECT `id` FROM `users` WHERE `email` = '$email' LIMIT 1");

if ($check_email && mysqli_num_rows($check_email) > 0) {
    echo "<script>
        alert('عذراً، هذا البريد الإلكتروني مسجل مسبقاً! يرجى استخدام بريد آخر.');
        window.history.back();
    </script>";
    exit();
}
        $sql = "INSERT INTO `users` (
                    `role`, `first_name`, `last_name`, `display_name`,
                    `email`, `password_hash`, `phone`, `address`, `is_active`, `is_deleted`
                ) VALUES (
                    'customer', '$first_name', '$last_name', '$display_name',
                    '$email', '$password_hash', '$phone', '$address', 1, 0
                )";

        if (mysqli_query($con, $sql)) {
            header('Location: tables-basic.php');
            exit;
        } else {
            $error = 'حدث خطأ أثناء حفظ الزبون: ' . mysqli_error($con);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <title>إضافة زبون</title>
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
</head>
<body style="background:#f5f5f9; padding:30px;">
  <div class="container" style="max-width:650px;">
    <div class="card p-4">
      <h4 class="mb-3">إضافة زبون جديد</h4>
      <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="mb-3">
          <label class="form-label">الاسم الأول</label>
          <input type="text" name="first_name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">الاسم الأخير</label>
          <input type="text" name="last_name" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">البريد الإلكتروني</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">رقم الهاتف</label>
          <input type="text" name="phone" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">العنوان</label>
          <input type="text" name="address" class="form-control">
        </div>
        <div class="mb-3">
          <label class="form-label">كلمة المرور (الافتراضية 123456)</label>
          <input type="password" name="password" class="form-control" placeholder="123456">
        </div>
        <button type="submit" class="btn btn-primary">حفظ الزبون</button>
        <a href="tables-basic.php" class="btn btn-secondary">رجوع لقائمة الزبائن</a>
      </form>
    </div>
  </div>
</body>
</html>