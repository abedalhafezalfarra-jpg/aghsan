<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$first_name = mysqli_real_escape_string($con, trim($_POST['FirstName'] ?? ''));
$last_name  = mysqli_real_escape_string($con, trim($_POST['LastName'] ?? ''));
$email      = mysqli_real_escape_string($con, trim($_POST['Email'] ?? ''));
$phone      = mysqli_real_escape_string($con, trim($_POST['PhoneNum'] ?? ''));
$address    = mysqli_real_escape_string($con, trim($_POST['AddressOfFieldWorker'] ?? ''));
$phone2     = mysqli_real_escape_string($con, trim($_POST['Phone2'] ?? ''));

if ($first_name === '' || $last_name === '' || $email === '') {
    echo 'يرجى تعبئة الحقول المطلوبة';
    exit;
}

$check = mysqli_query($con, "SELECT `id` FROM `users` WHERE `email` = '$email' LIMIT 1");
if ($check && mysqli_num_rows($check) > 0) {
    echo 'البريد الإلكتروني مستخدم مسبقاً! أدخل بريداً إلكترونياً جديداً للموظف.';
    exit;
}

$display_name = mysqli_real_escape_string($con, trim($first_name . ' ' . $last_name));
$default_pass = mysqli_real_escape_string($con, password_hash('123456', PASSWORD_DEFAULT));

$sql = "INSERT INTO `users` (`role`, `first_name`, `last_name`, `display_name`, `email`, `password_hash`, `phone`, `mobile`, `address`)
        VALUES ('fieldworker', '$first_name', '$last_name', '$display_name', '$email', '$default_pass', '$phone', '$phone2', '$address')";

if (mysqli_query($con, $sql)) {
    echo 1;
} else {
    echo 'خطأ SQL: ' . mysqli_error($con);
}