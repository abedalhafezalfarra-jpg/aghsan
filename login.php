<?php
// login.php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/config/auth.php';

if (is_logged_in()) {
    redirect_by_role($_SESSION['role']);
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $loginInput = trim($_POST['name'] ?? '');
    $password   = $_POST['password'] ?? '';

    if ($loginInput === '' || $password === '') {
        $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور.';
    } else {
        $stmt = $pdo->prepare("
            SELECT id, role, admin_id, first_name, last_name, display_name, email, password_hash, business_name, is_active, is_deleted
            FROM users
            WHERE email = :email
            LIMIT 1
        ");
        $stmt->execute(['email' => $loginInput]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password_hash'])) {
            $error = 'البريد الإلكتروني أو كلمة المرور غير صحيحة.';
        } elseif ((int)$user['is_active'] !== 1 || (int)$user['is_deleted'] === 1) {
            $error = 'هذا الحساب غير نشط أو محذوف.';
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
            } elseif ($user['role'] === 'fieldworker') {
                header('Location: fieldworker_dashboard.php');
                exit;
            } else {
                header('Location: customer_portal.php');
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
    <title>تسجيل الدخول - أغصان</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
    <?php if (isset($_GET['show']) && (int)$_GET['show'] === 1): ?>
        <script>alert('تم تسجيلك بنجاح يمكنك الآن تسجيل الدخول');</script>
    <?php endif; ?>
</head>

<body class="login">
    <div class="back">
        <div class="np">
            <h1><i>أغصان</i></h1>
            <a href="">مرحباً بعودتك !</a>
            <br><br>
            <div class="n">
                <?php if ($error !== ''): ?>
                    <div class="form" style="color: #b91c1c; background: #fee2e2; padding: 10px; border-radius: 6px; margin-bottom: 12px;">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" name="login" action="login.php">
                    <input type="text" placeholder="البريد الإلكتروني" name="name" id="name" required value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    <br><br>
                    <input type="password" placeholder="كلمة المرور" name="password" id="password" required>
                    <br><br>
                    <p><input type="checkbox" id="check" name="remember"> احتفظ بتسجيل الدخول</p>
                    <button type="submit" id="login" value="Login">تسجيل الدخول</button>
                </form>
            </div>
            <br>
            <a href="forgot-password.php">نسيت كلمة المرور؟</a>
        </div>
        <br>
        <div class="links">
            <a href="freeTtial.php" class="free">ليس لديك تسجيل دخول؟ <span>جرب أغصان مجاناً</span></a>
            <br>
            <hr>
            <br>
            <a style="font-size: 20px;" href="TermOfUse.html">فريق العمل</a>
            <a style="font-size: 20px; margin-right: 15px;" href="privcy1.html">سياسة الخصوصية</a>
            <a style="font-size: 20px; margin-right: 15px;" href="deatal.html">تفاصيل العرض</a>
        </div>
    </div>
</body>

</html>