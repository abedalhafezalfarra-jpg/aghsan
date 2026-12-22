<?php
session_start();

$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$status_msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $current_pass = $_POST['current_password'] ?? '';
    $new_pass = $_POST['new_password'] ?? '';
    $confirm_pass = $_POST['confirm_password'] ?? '';

    if ($email === '' || $current_pass === '' || $new_pass === '' || $confirm_pass === '') {
        $status_msg = 'يرجى تعبئة جميع الحقول.';
    } elseif ($new_pass !== $confirm_pass) {
        $status_msg = 'كلمة السر الجديدة غير متطابقة مع تأكيد كلمة السر.';
    } else {
        $email_safe = mysqli_real_escape_string($con, $email);
        $res = mysqli_query($con, "SELECT * FROM `users` WHERE `email` = '$email_safe' LIMIT 1");
        $user = $res ? mysqli_fetch_assoc($res) : null;

        if (!$user) {
            $status_msg = 'الحساب غير موجود.';
        } else {
            $stored_hash = $user['password_hash'] ?? '';
            $is_valid = password_verify($current_pass, $stored_hash) || ($current_pass === $stored_hash);

            if (!$is_valid) {
                $status_msg = 'كلمة السر الحالية غير صحيحة.';
            } else {
                $new_hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $new_hash_safe = mysqli_real_escape_string($con, $new_hash);
                $upd = mysqli_query($con, "UPDATE `users` SET `password_hash` = '$new_hash_safe' WHERE `email` = '$email_safe'");
                if ($upd) {
    echo "<script>
        alert('تم تغيير كلمة السر بنجاح!');
        window.location.href = '/projectgraduationNew/admin/html/index.php';
    </script>";
    exit();
} else {
    $status_msg = 'حدث خطأ أثناء تحديث كلمة السر.';
}
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تغيير كلمة السر</title>
    <link rel="stylesheet" href="/projectgraduationNew/admin/assets/vendor/css/core.css">
    <link rel="stylesheet" href="/projectgraduationNew/admin/assets/vendor/css/theme-default.css">
</head>

<body class="login">
    <div class="back">
        <div class="np">
            <h1><i>أغصان</i></h1>
            <h3>تغيير كلمة السر</h3>
            <?php if ($status_msg !== ''): ?>
            <p><?= htmlspecialchars($status_msg, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <form method="POST" action="">
                <div>
                    <label for="email">البريد الإلكتروني:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <br>
                <div>
                    <label for="current_password">كلمة السر الحالية:</label>
                    <input type="password" id="current_password" name="current_password" required>
                </div>
                <br>
                <div>
                    <label for="new_password">كلمة السر الجديدة:</label>
                    <input type="password" id="new_password" name="new_password" required>
                </div>
                <br>
                <div>
                    <label for="confirm_password">تأكيد كلمة السر الجديدة:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                <br>
                <button type="submit" class="btn btn-primary">حفظ كلمة السر</button>
            </form>
        </div>
    </div>
</body>

</html>