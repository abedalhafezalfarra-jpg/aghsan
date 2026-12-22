<?php
header('Content-Type: text/plain; charset=utf-8');

$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$id          = isset($_POST['id']) ? intval($_POST['id']) : 0;
$nameservice = isset($_POST['nameservice']) ? trim($_POST['nameservice']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$price       = isset($_POST['price']) ? trim($_POST['price']) : '';
$time        = isset($_POST['time']) ? trim($_POST['time']) : '';

if ($id <= 0) {
    $resFirst = mysqli_query($con, "SELECT id FROM `newservice` ORDER BY id ASC LIMIT 1");
    if ($resFirst && ($row = mysqli_fetch_assoc($resFirst))) {
        $id = (int) $row['id'];
    }
}

if ($id <= 0) {
    echo 'لم يتم العثور على الخدمة المطلوبة تعديلها';
    mysqli_close($con);
    exit;
}

$stmt = mysqli_prepare(
    $con,
    "UPDATE `newservice` SET `nameservice` = ?, `description` = ?, `price` = ?, `time` = ? WHERE `id` = ?"
);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssi", $nameservice, $description, $price, $time, $id);
    if (mysqli_stmt_execute($stmt)) {
        echo '1';
    } else {
        echo 'حدث خطأ أثناء تحديث بيانات الخدمة';
    }
    mysqli_stmt_close($stmt);
} else {
    echo 'فشل تجهيز استعلام التحديث';
}

mysqli_close($con);
?>