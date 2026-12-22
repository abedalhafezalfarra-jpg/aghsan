<?php
session_start();

$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$message = '';
$redirect_url = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'], $_POST['newemail'], $_POST['confirmemail'])) {
    $email = trim($_POST['email']);
    $newemail = trim($_POST['newemail']);
    $confirmemail = trim($_POST['confirmemail']);

    if ($email === '' || $newemail === '' || $confirmemail === '') {
        $message = 'يرجى تعبئة جميع الحقول المطلوبة!';
    } elseif ($newemail !== $confirmemail) {
        $message = 'الإيميل الجديد وتأكيد الإيميل غير متطابقين!';
    } else {
        $email_safe = mysqli_real_escape_string($con, $email);
        $newemail_safe = mysqli_real_escape_string($con, $newemail);

        $check_sql = "SELECT * FROM `users` WHERE `email` = '$email_safe' LIMIT 1";
        $result = mysqli_query($con, $check_sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $update_sql = "UPDATE `users` SET `email` = '$newemail_safe' WHERE `email` = '$email_safe'";
            if (mysqli_query($con, $update_sql)) {
                $message = 'تم تغيير الإيميل بنجاح!';
                $redirect_url = '/projectgraduationNew/admin/html/accountAdmin.php';
            } else {
                $message = 'حدث خطأ أثناء تحديث الإيميل: ' . mysqli_error($con);
            }
        } else {
            $message = 'الإيميل القديم غير موجود في قاعدة البيانات!';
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
    <title>تغيير البريد الإلكتروني</title>
    <link rel="stylesheet" href="/projectgraduationNew/admin/assets/vendor/css/core.css">
    <link rel="stylesheet" href="/projectgraduationNew/admin/assets/vendor/css/theme-default.css">
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
</head>

<body class="login">
    <div class="back">
        <div class="np">
            <h1><i>أغصان</i></h1>
            <br><br>
            <div class="n">
                <form method="POST" action="">
                    <label for="email">الإيميل الحالي:</label>
                    <input type="email" id="email" name="email" placeholder="الإيميل القديم" required>
                    <br><br>

                    <label for="newemail">الإيميل الجديد:</label>
                    <input type="email" id="newemail" name="newemail" placeholder="الإيميل الجديد" required>
                    <br><br>

                    <label for="confirmemail">تأكيد الإيميل:</label>
                    <input type="email" id="confirmemail" name="confirmemail" placeholder="تأكيد الإيميل الجديد" required>
                    <br><br>

                    <button type="submit" name="subforgot" id="login" class="btn btn-primary">تغيير</button>
                </form>
            </div>
        </div>
    </div>

    <?php if ($message !== ''): ?>
    <script>
        alert(<?= json_encode($message, JSON_UNESCAPED_UNICODE) ?>);
        <?php if ($redirect_url !== ''): ?>
        window.location.href = <?= json_encode($redirect_url) ?>;
        <?php endif; ?>
    </script>
    <?php endif; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>