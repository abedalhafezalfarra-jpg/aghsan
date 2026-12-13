<?php
// forgot-password.php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email           = trim($_POST['email'] ?? '');
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($email === '' || $newPassword === '' || $confirmPassword === '') {
        $error = 'يرجى تعبئة جميع الحقول المطلوبة.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'صيغة البريد الإلكتروني غير صحيحة.';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'كلمة المرور الجديدة وتأكيدها غير متطابقين.';
    } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $newPassword)) {
        $error = 'كلمة المرور يجب أن تكون 8 أحرف على الأقل وتحتوي على حرف كبير وحرف صغير ورقم.';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email AND is_deleted = 0 LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            $error = 'لا يوجد حساب مسجل بهذا البريد الإلكتروني.';
        } else {
            $passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $pdo->prepare('UPDATE users SET password_hash = :password_hash WHERE id = :id');
            $update->execute([
                'password_hash' => $passwordHash,
                'id'            => $user['id'],
            ]);
            $success = 'تم تحديث كلمة المرور بنجاح! يمكنك الآن تسجيل الدخول.';
        }
    }
}
?>
<!DOCTYPE html>
<html dir="rtl" lang="ar">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>استعادة كلمة المرور - أغصان</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login">
    <div class="back">
        <div class="np">
            <h1><i>أغصان</i></h1>
            <a href="">إعادة تعيين كلمة المرور</a>
            <br><br>
            <div class="n">
                <?php if ($error !== ''): ?>
                    <div style="color: #b91c1c; background: #fee2e2; padding: 10px; border-radius: 6px; margin-bottom: 12px;">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <?php if ($success !== ''): ?>
                    <div style="color: #15803d; background: #dcfce7; padding: 10px; border-radius: 6px; margin-bottom: 12px;">
                        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="forgot-password.php">
                    <input type="email" name="email" placeholder="البريد الإلكتروني المسجل" required value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <br><br>
                    <input type="password" name="new_password" placeholder="كلمة المرور الجديدة" required>
                    <br><br>
                    <input type="password" name="confirm_password" placeholder="تأكيد كلمة المرور الجديدة" required>
                    <br><br>
                    <button type="submit" id="login">تحديث كلمة المرور</button>
                </form>
            </div>
            <br>
            <a href="login.php">العودة إلى تسجيل الدخول</a>
        </div>
    </div>
</body>

</html>