<?php
// توصيل قاعدة البيانات
$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
if (!$con) {
    http_response_code(500);
    echo "فشل الاتصال بقاعدة البيانات: " . mysqli_connect_error();
    exit;
}
mysqli_set_charset($con, "utf8mb4");

// حذف جميع الحجوزات من جدول bookings
if (isset($_POST['delete_all'])) {
    $sql = "DELETE FROM `bookings`";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "تم حذف البيانات بنجاح";
    } else {
        http_response_code(500);
        echo "خطأ في حذف البيانات: " . mysqli_error($con);
    }
    exit;
}

// حذف الحجوزات المحددة من جدول bookings
if (isset($_POST['delete_selected'])) {
    $rawIds = $_POST['ids'] ?? '';
    if (empty($rawIds)) {
        http_response_code(400);
        echo "لم يتم تحديد أي عنصر للحذف";
        exit;
    }

    $ids_array = is_array($rawIds) ? $rawIds : explode(',', $rawIds);
    $clean_ids = [];

    foreach ($ids_array as $item) {
        $num = (int)trim($item);
        if ($num > 0) {
            $clean_ids[] = $num;
        }
    }

    if (empty($clean_ids)) {
        http_response_code(400);
        echo "معرّفات الحجوزات غير صالحة";
        exit;
    }

    $ids_list = implode(',', $clean_ids);
    $sql = "DELETE FROM `bookings` WHERE `id` IN ($ids_list)";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo "تم حذف المحدد بنجاح";
    } else {
        http_response_code(500);
        echo "خطأ في حذف المحدد: " . mysqli_error($con);
    }
    exit;
}
?>