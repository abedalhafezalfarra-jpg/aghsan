<?php
header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
} else {
    $con = mysqli_connect('sql209.infinityfree.com', 'if0_43604047', 'Abed8085724', 'if0_43604047_aghsan');
}

if (!$con) {
    echo 'فشل الاتصال بقاعدة البيانات';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

$id          = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$customer    = isset($_POST['customer']) ? trim((string)$_POST['customer']) : '';
$locations   = isset($_POST['locations']) ? trim((string)$_POST['locations']) : '';
$services    = isset($_POST['services']) ? trim((string)$_POST['services']) : '';
$dates       = isset($_POST['dates']) ? trim((string)$_POST['dates']) : '';
$feildworker = isset($_POST['feildworker']) ? trim((string)$_POST['feildworker']) : '';
$notes       = isset($_POST['notes']) ? trim((string)$_POST['notes']) : '';

if ($id <= 0) {
    echo 'لم يتم تحديد رقم الحجز الصحيح';
    mysqli_close($con);
    exit;
}

$curRes = mysqli_query($con, "SELECT * FROM `bookings` WHERE `id` = $id LIMIT 1");
$current = $curRes ? (mysqli_fetch_assoc($curRes) ?? []) : [];
if (empty($current)) {
    echo 'الحجز غير موجود في قاعدة البيانات';
    mysqli_close($con);
    exit;
}

$nameParts = preg_split('/\s+/u', $customer, 2);
$firstName = $nameParts[0] ?? '';
$lastName  = $nameParts[1] ?? '';

if (preg_match('/^(.+?)\s*[-–،,]\s*(.+)$/u', $locations, $matches)) {
    $bookingCity    = trim($matches[1]);
    $bookingAddress = trim($matches[2]);
} else {
    $bookingCity    = $locations;
    $bookingAddress = (string)($current['booking_address'] ?? '');
}

$serviceId = (int)($current['service_id'] ?? 0);
if ($services !== '') {
    if (!ctype_digit($services)) {
        echo 'رقم الخدمة يجب أن يكون رقماً صحيحاً';
        mysqli_close($con);
        exit;
    }
    $requestedServiceId = (int)$services;
    $srvCheck = mysqli_query($con, "SELECT `id` FROM `services` WHERE `id` = $requestedServiceId LIMIT 1");
    if (!$srvCheck || mysqli_num_rows($srvCheck) === 0) {
        echo "رقم الخدمة ($requestedServiceId) غير موجود في جدول الخدمات (services).";
        mysqli_close($con);
        exit;
    }
    $serviceId = $requestedServiceId;
}

$workerId = ctype_digit($feildworker) ? (int)$feildworker : (int)($current['fieldworker_id'] ?? 0);

$startDatetime = $current['start_datetime'] ?? null;
if ($dates !== '') {
    $timePart = !empty($startDatetime) ? date('H:i:s', strtotime((string)$startDatetime)) : '09:00:00';
    $startDatetime = $dates . ' ' . $timePart;
}

$columns = [];
$colRes = mysqli_query($con, "SHOW COLUMNS FROM `bookings`");
if ($colRes) {
    while ($colRow = mysqli_fetch_assoc($colRes)) {
        $columns[] = $colRow['Field'];
    }
}

$updates = [];
$params  = [];
$types   = '';

if (in_array('customer_first_name', $columns, true)) {
    $updates[] = "`customer_first_name` = ?";
    $params[]  = $firstName;
    $types    .= 's';
}
if (in_array('customer_last_name', $columns, true)) {
    $updates[] = "`customer_last_name` = ?";
    $params[]  = $lastName;
    $types    .= 's';
}
if (in_array('booking_city', $columns, true)) {
    $updates[] = "`booking_city` = ?";
    $params[]  = $bookingCity;
    $types    .= 's';
}
if (in_array('booking_address', $columns, true)) {
    $updates[] = "`booking_address` = ?";
    $params[]  = $bookingAddress;
    $types    .= 's';
}
if (in_array('service_id', $columns, true) && $serviceId > 0) {
    $updates[] = "`service_id` = ?";
    $params[]  = $serviceId;
    $types    .= 'i';
}
if (in_array('fieldworker_id', $columns, true)) {
    $updates[] = "`fieldworker_id` = ?";
    $params[]  = $workerId > 0 ? $workerId : null;
    $types    .= 'i';
}
if (in_array('start_datetime', $columns, true) && $startDatetime !== null) {
    $updates[] = "`start_datetime` = ?";
    $params[]  = $startDatetime;
    $types    .= 's';
}
if (in_array('notes', $columns, true)) {
    $updates[] = "`notes` = ?";
    $params[]  = $notes;
    $types    .= 's';
}

if (empty($updates)) {
    echo 'لا توجد أعمدة قابلة للتحديث في جدول bookings';
    mysqli_close($con);
    exit;
}

$sql = "UPDATE `bookings` SET " . implode(', ', $updates) . " WHERE `id` = ? LIMIT 1";
$params[] = $id;
$types   .= 'i';

try {
    $stmt = mysqli_prepare($con, $sql);
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        if (mysqli_stmt_execute($stmt)) {
            echo '1';
        } else {
            echo 'حدث خطأ أثناء تحديث الحجز: ' . mysqli_stmt_error($stmt);
        }
        mysqli_stmt_close($stmt);
    } else {
        echo 'فشل تجهيز استعلام التحديث: ' . mysqli_error($con);
    }
} catch (mysqli_sql_exception $e) {
    echo 'خطأ في قاعدة البيانات: ' . $e->getMessage();
}

mysqli_close($con);
?>