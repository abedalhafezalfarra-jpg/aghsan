<?php
header('Content-Type: text/plain; charset=utf-8');

$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
if (!$con) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$id           = isset($_POST['id']) ? intval($_POST['id']) : 0;
$namee        = isset($_POST['namee']) ? trim($_POST['namee']) : '';
$descriptions = isset($_POST['descriptions']) ? trim($_POST['descriptions']) : '';

if ($id <= 0) {
    $resFirst = mysqli_query($con, "SELECT id FROM `customfeild` ORDER BY id ASC LIMIT 1");
    if ($resFirst && ($row = mysqli_fetch_assoc($resFirst))) {
        $id = (int) $row['id'];
    }
}

if ($id <= 0) {
    echo 'لم يتم العثور على الحقل المطلوب تعديله';
    mysqli_close($con);
    exit;
}

$stmt = mysqli_prepare(
    $con,
    "UPDATE `customfeild` SET `namee` = ?, `descriptions` = ? WHERE `id` = ?"
);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssi", $namee, $descriptions, $id);
    if (mysqli_stmt_execute($stmt)) {
        echo '1';
    } else {
        echo 'حدث خطأ أثناء تحديث الحقل';
    }
    mysqli_stmt_close($stmt);
} else {
    echo 'فشل تجهيز استعلام التحديث';
}

mysqli_close($con);
?>