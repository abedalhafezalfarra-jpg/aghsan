<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

if (!empty($_POST['delete_all'])) {
    $sql = "DELETE FROM `users` WHERE `role` = 'fieldworker'";
    if (mysqli_query($con, $sql)) {
        echo '1';
    } else {
        echo mysqli_error($con);
    }
    exit;
}

if (!empty($_POST['delete_selected'])) {
    $rawIds = $_POST['ids'] ?? '';
    $idsArray = is_array($rawIds) ? $rawIds : explode(',', (string)$rawIds);
    $cleanIds = [];

    foreach ($idsArray as $id) {
        $num = (int)trim((string)$id);
        if ($num > 0) {
            $cleanIds[] = $num;
        }
    }

    if (empty($cleanIds)) {
        echo 'لم يتم تحديد أي موظف صالح للحذف';
        exit;
    }

    $inList = implode(',', $cleanIds);
    $sql = "DELETE FROM `users` WHERE `role` = 'fieldworker' AND `id` IN ($inList)";
    if (mysqli_query($con, $sql)) {
        echo '1';
    } else {
        echo mysqli_error($con);
    }
    exit;
}

echo 'طلب غير صالح';