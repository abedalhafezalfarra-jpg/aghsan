<?php
session_start();
header('Content-Type: text/plain; charset=utf-8');

$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
if (!$con) {
  echo 'فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error();
  exit;
}
mysqli_set_charset($con, 'utf8mb4');

if (isset($_POST['customer'])) {
  $customer = trim(mysqli_real_escape_string($con, stripslashes($_POST['customer'])));
  $locations = trim(mysqli_real_escape_string($con, stripslashes($_POST['locations'] ?? '')));
  $services = (int)($_POST['services'] ?? 0);
  $dates = trim(mysqli_real_escape_string($con, stripslashes($_POST['dates'] ?? '')));
  $feildworker_raw = trim($_POST['feildworker'] ?? '');
  $notes = trim(mysqli_real_escape_string($con, stripslashes($_POST['notes'] ?? '')));

  if ($services <= 0) {
    $srv_res = mysqli_query($con, "SELECT `id` FROM `services` ORDER BY `id` ASC LIMIT 1");
    if ($srv_res && $srv_row = mysqli_fetch_assoc($srv_res)) {
      $services = (int)$srv_row['id'];
    }
  }

  $parts = preg_split('/\s+/u', $customer, 2);
  $first_name = mysqli_real_escape_string($con, $parts[0] ?? $customer);
  $last_name = mysqli_real_escape_string($con, $parts[1] ?? '');

  $admin_id = isset($_SESSION['admin_id']) && (int)$_SESSION['admin_id'] > 0 ? (int)$_SESSION['admin_id'] : 0;
  if ($admin_id <= 0) {
    $adm_res = mysqli_query($con, "SELECT `id` FROM `users` WHERE `role` = 'admin' ORDER BY `id` ASC LIMIT 1");
    if ($adm_res && $adm_row = mysqli_fetch_assoc($adm_res)) {
      $admin_id = (int)$adm_row['id'];
    } else {
      $any_res = mysqli_query($con, "SELECT `id` FROM `users` ORDER BY `id` ASC LIMIT 1");
      if ($any_res && $any_row = mysqli_fetch_assoc($any_res)) {
        $admin_id = (int)$any_row['id'];
      }
    }
  }

  $fieldworker_sql = 'NULL';
  if ($feildworker_raw !== '') {
    if (is_numeric($feildworker_raw) && (int)$feildworker_raw > 0) {
      $fw_id = (int)$feildworker_raw;
      $fw_chk = mysqli_query($con, "SELECT `id` FROM `users` WHERE `id` = $fw_id LIMIT 1");
      if ($fw_chk && mysqli_num_rows($fw_chk) > 0) {
        $fieldworker_sql = $fw_id;
      }
    } else {
      $fw_esc = mysqli_real_escape_string($con, $feildworker_raw);
      $fw_by_name = mysqli_query($con, "SELECT `id` FROM `users` WHERE `role` = 'fieldworker' AND (`display_name` LIKE '%$fw_esc%' OR `first_name` LIKE '%$fw_esc%') LIMIT 1");
      if ($fw_by_name && $fw_row = mysqli_fetch_assoc($fw_by_name)) {
        $fieldworker_sql = (int)$fw_row['id'];
      }
    }
  }

  $start_datetime = ($dates !== '') ? $dates . ' 09:00:00' : date('Y-m-d H:i:s');
  $customer_email = 'booking_' . time() . '@local.invalid';
  $customer_mobile = '0000000000';

  $query = "INSERT INTO `bookings` (
      `admin_id`,
      `service_id`,
      `fieldworker_id`,
      `customer_first_name`,
      `customer_last_name`,
      `customer_email`,
      `customer_mobile`,
      `booking_city`,
      `booking_address`,
      `instructions`,
      `start_datetime`
    ) VALUES (
      $admin_id,
      $services,
      $fieldworker_sql,
      '$first_name',
      '$last_name',
      '$customer_email',
      '$customer_mobile',
      '$locations',
      '$locations',
      '$notes',
      '$start_datetime'
    )";

  $result = mysqli_query($con, $query);

  if ($result) {
    echo 1;
  } else {
    echo mysqli_error($con);
  }
}
?>