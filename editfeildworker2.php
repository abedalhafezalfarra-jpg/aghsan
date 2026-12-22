<?php
header('Content-Type: text/plain; charset=utf-8');

$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$id                   = isset($_POST['id']) && (int)$_POST['id'] > 0
                        ? (int)$_POST['id']
                        : (isset($_POST['worker_id']) ? (int)$_POST['worker_id'] : 0);
$FirstName            = isset($_POST['FirstName']) ? trim($_POST['FirstName']) : '';
$LastName             = isset($_POST['LastName']) ? trim($_POST['LastName']) : '';
$Email                = isset($_POST['Email']) ? trim($_POST['Email']) : '';
$PhoneNum             = isset($_POST['PhoneNum']) ? trim($_POST['PhoneNum']) : '';
$AddressOfFieldWorker = isset($_POST['AddressOfFieldWorker']) ? trim($_POST['AddressOfFieldWorker']) : '';
$Phone2               = isset($_POST['Phone2']) ? trim($_POST['Phone2']) : '';

if ($FirstName === '' || $LastName === '' || $Email === '') {
    echo 'الرجاء تعبئة كافة الحقول المطلوبة!';
    mysqli_close($con);
    exit;
}

if ($id <= 0) {
    $resFirst = mysqli_query($con, "SELECT `id` FROM `users` WHERE `role` = 'fieldworker' ORDER BY `id` ASC LIMIT 1");
    if ($resFirst && ($row = mysqli_fetch_assoc($resFirst))) {
        $id = (int)$row['id'];
    }
}

if ($id <= 0) {
    echo 'لم يتم العثور على الموظف المطلوب تعديله';
    mysqli_close($con);
    exit;
}

$checkEmail = mysqli_prepare($con, "SELECT `id` FROM `users` WHERE `email` = ? AND `id` != ? LIMIT 1");
if ($checkEmail) {
    mysqli_stmt_bind_param($checkEmail, "si", $Email, $id);
    mysqli_stmt_execute($checkEmail);
    $dupRes = mysqli_stmt_get_result($checkEmail);
    if ($dupRes && mysqli_num_rows($dupRes) > 0) {
        echo 'البريد الإلكتروني مستخدم مسبقاً لموظف أو مستخدم آخر';
        mysqli_stmt_close($checkEmail);
        mysqli_close($con);
        exit;
    }
    mysqli_stmt_close($checkEmail);
}

$DisplayName = trim($FirstName . ' ' . $LastName);

$stmt = mysqli_prepare(
    $con,
    "UPDATE `users`
     SET `first_name` = ?,
         `last_name` = ?,
         `display_name` = ?,
         `email` = ?,
         `phone` = ?,
         `address` = ?,
         `mobile` = ?
     WHERE `id` = ? AND `role` = 'fieldworker'"
);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssssssi", $FirstName, $LastName, $DisplayName, $Email, $PhoneNum, $AddressOfFieldWorker, $Phone2, $id);
    if (mysqli_stmt_execute($stmt)) {
        echo '1';
    } else {
        echo 'حدث خطأ أثناء تحديث بيانات الموظف: ' . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);
} else {
    echo 'فشل تجهيز استعلام التحديث: ' . mysqli_error($con);
}

mysqli_close($con);
?>