<?php
if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
} else {
    $con = mysqli_connect('sql209.infinityfree.com', 'if0_43604047', 'Abed8085724', 'if0_43604047_aghsan');
}

if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = trim((string)($_POST['first_name'] ?? ''));
    $last_name  = trim((string)($_POST['last_name'] ?? ''));
    $email      = trim((string)($_POST['email'] ?? ''));
    $phone      = trim((string)($_POST['phone'] ?? ''));
    $address    = trim((string)($_POST['address'] ?? ''));
    $password   = (string)($_POST['password'] ?? '');

    if ($first_name === '' || $email === '') {
        $error = 'يرجى إدخال الاسم الأول والبريد الإلكتروني.';
    } else {
        $display_name  = trim($first_name . ' ' . $last_name);
        $password_hash = password_hash($password !== '' ? $password : '123456', PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $con,
            "INSERT INTO `users` (
                `role`, `first_name`, `last_name`, `display_name`,
                `email`, `password_hash`, `phone`, `address`, `is_active`, `is_deleted`
            ) VALUES ('fieldworker', ?, ?, ?, ?, ?, ?, ?, 1, 0)"
        );
// 1. فحص إذا كان البريد الإلكتروني مسجلاً مسبقاً
    $check_stmt = mysqli_prepare($con, "SELECT `id` FROM `users` WHERE `email` = ? LIMIT 1");
    mysqli_stmt_bind_param($check_stmt, "s", $email);
    mysqli_stmt_execute($check_stmt);
    mysqli_stmt_store_result($check_stmt);

    if (mysqli_stmt_num_rows($check_stmt) > 0) {
        $error = 'عذراً، هذا البريد الإلكتروني مسجل مسبقاً! يرجى استخدام بريد آخر.';
        mysqli_stmt_close($check_stmt);
    } else {
        mysqli_stmt_close($check_stmt);

        if ($stmt) {
            mysqli_stmt_bind_param(
                $stmt,
                "sssssss", // ← تأكد من إبقاء نفس حروف الـ bind_param الموجودة عندك كما هي
                $first_name,
                $last_name,
                $display_name,
                $email,
                $password_hash,
                $phone,
                $address
            );

            if (mysqli_stmt_execute($stmt)) {
                mysqli_stmt_close($stmt);
                mysqli_close($con);
                header('Location: allfieldworker.php');
                exit;
            } else {
                $error = 'حدث خطأ أثناء حفظ الموظف: ' . mysqli_stmt_error($stmt);
                mysqli_stmt_close($stmt);
            }
        } else {
            $error = 'فشل تجهيز الاستعلام: ' . mysqli_error($con);
        }
    }
       }
}

?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="utf-8" />
  <title>إضافة موظف</title>
  <link rel="stylesheet" href="../assets/vendor/css/core.css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" />
</head>
<body style="background:#f5f5f9; padding:30px;">
  <div class="container" style="max-width:650px;">
    <div class="card p-4">
      <h4 class="mb-3">إضافة موظف جديد</h4>
      <?php if ($error !== ''): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
      <?php endif; ?>
      <form method="POST" action="">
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
        <button type="submit" class="btn btn-primary">حفظ الموظف</button>
        <a href="allfieldworker.php" class="btn btn-secondary">رجوع لقائمة الموظفين</a>
      </form>
    </div>
  </div>
</body>
</html>