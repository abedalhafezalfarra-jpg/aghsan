<?php
header('Content-Type: text/plain; charset=utf-8');

$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
if (!$con) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$id      = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$fname   = isset($_POST['fnames']) ? trim((string)$_POST['fnames']) : '';
$lname   = isset($_POST['lnames']) ? trim((string)$_POST['lnames']) : '';
$email   = isset($_POST['emails']) ? trim((string)$_POST['emails']) : '';
$phone   = isset($_POST['phones']) ? trim((string)$_POST['phones']) : '';
$country = isset($_POST['countrys']) ? trim((string)$_POST['countrys']) : '';
$city    = isset($_POST['citys']) ? trim((string)$_POST['citys']) : '';

if ($id <= 0 && $email !== '') {
    $stmtFind = mysqli_prepare($con, "SELECT `id` FROM `users` WHERE `email` = ? LIMIT 1");
    if ($stmtFind) {
        mysqli_stmt_bind_param($stmtFind, "s", $email);
        mysqli_stmt_execute($stmtFind);
        $resFind = mysqli_stmt_get_result($stmtFind);
        if ($row = mysqli_fetch_assoc($resFind)) {
            $id = (int)$row['id'];
        }
        mysqli_stmt_close($stmtFind);
    }
}

if ($id <= 0) {
    echo 'لم يتم العثور على الزبون المطلوب تعديله';
    mysqli_close($con);
    exit;
}

$stmtUpdate = mysqli_prepare(
    $con,
    "UPDATE `users` SET `first_name` = ?, `last_name` = ?, `email` = ?, `phone` = ?, `country` = ?, `city` = ? WHERE `id` = ? LIMIT 1"
);

if ($stmtUpdate) {
    mysqli_stmt_bind_param($stmtUpdate, "ssssssi", $fname, $lname, $email, $phone, $country, $city, $id);
    if (mysqli_stmt_execute($stmtUpdate)) {
        echo '1';
    } else {
        echo 'حدث خطأ أثناء تحديث البيانات: ' . mysqli_stmt_error($stmtUpdate);
    }
    mysqli_stmt_close($stmtUpdate);
} else {
    echo 'فشل تجهيز استعلام التحديث: ' . mysqli_error($con);
}

mysqli_close($con);
?>