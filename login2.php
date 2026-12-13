<?php
// login2.php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    redirect_by_role($_SESSION['role']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selectedRole = $_POST['role_type'] ?? 'admin';
    $email        = trim($_POST['email'] ?? '');
    $password     = $_POST['password'] ?? '';

    if (!in_array($selectedRole, ['admin', 'fieldworker'], true)) {
        $selectedRole = 'admin';
    }

    if ($email === '' || $password === '') {
        $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور.';
    } else {
        $stmt = $pdo->prepare("
            SELECT id, role, admin_id, first_name, last_name, display_name, email, password_hash, business_name, is_active, is_deleted
            FROM users
            WHERE email = :email AND role = :role
            LIMIT 1
        ");
        $stmt->execute([
            'email' => $email,
            'role'  => $selectedRole,
        ]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'بيانات الدخول غير صحيحة للدور المختار.';
        } elseif ((int)$user['is_active'] !== 1 || (int)$user['is_deleted'] === 1) {
            $error = 'الحساب غير نشط أو محذوف.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id']       = (int)$user['id'];
            $_SESSION['role']          = $user['role'];
            $_SESSION['admin_id']      = $user['role'] === 'admin' ? (int)$user['id'] : (int)$user['admin_id'];
            $_SESSION['first_name']    = $user['first_name'];
            $_SESSION['last_name']     = $user['last_name'];
            $_SESSION['display_name']  = $user['display_name'] ?: ($user['first_name'] . ' ' . $user['last_name']);
            $_SESSION['email']         = $user['email'];
            $_SESSION['business_name'] = $user['business_name'] ?? '';

            if ($user['role'] === 'admin') {
                header('Location: elham/html/index.php');
                exit;
            } else {
                header('Location: fieldworker_dashboard.php');
                exit;
            }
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
    <title>دخول العاملين والشركات - أغصان</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body class="login">
    <div class="back">
        <div class="np">
            <h1><i>أغصان</i></h1>
            <br>
            <div class="n">
                <?php if ($error !== ''): ?>
                    <div class="form" style="color: #b91c1c; background: #fee2e2; padding: 10px; border-radius: 6px; margin-bottom: 12px;">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="login2.php">
                    <div style="text-align: right; padding-right: 5%;">
                        <label for="role_type">العاملين:</label>
                    </div>
                    <br>
                    <select name="role_type" id="role_type" style="color: dimgrey; text-align: right; width: 100%; padding: 8px;">
                        <option value="admin" <?= (($_POST['role_type'] ?? '') === 'admin') ? 'selected' : '' ?>>الدخول كصاحب الشركة</option>
                        <option value="fieldworker" <?= (($_POST['role_type'] ?? '') === 'fieldworker') ? 'selected' : '' ?>>الدخول كعامل</option>
                    </select>
                    <br><br>
                    <input type="email" name="email" placeholder="البريد الإلكتروني" required value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <br><br>
                    <input type="password" name="password" placeholder="كلمة المرور" required>
                    <br><br>
                    <button type="submit" id="login">تسجيل الدخول</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>