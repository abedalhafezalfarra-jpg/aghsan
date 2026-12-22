<?php
session_start();
 $con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');

if (!$con) {
    echo "Connection failed: " . mysqli_connect_error();
    exit;
}

if (isset($_REQUEST['drone'])) {
    $typee = isset($_REQUEST['drone']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['drone'])) : 'personal';
    $tradename = isset($_REQUEST['tradename']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['tradename'])) : '';
    $fname = isset($_REQUEST['fname']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['fname'])) : '';
    $lname = isset($_REQUEST['lname']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['lname'])) : '';
    $email = isset($_REQUEST['email']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['email'])) : '';
    $phone = isset($_REQUEST['phone']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['phone'])) : '';
    $country = isset($_REQUEST['country']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['country'])) : '';
    $city = isset($_REQUEST['city']) ? mysqli_real_escape_string($con, stripslashes($_REQUEST['city'])) : '';

    $role = 'customer';
    $display_name = trim($fname . ' ' . $lname);
    if ($display_name === '' && $tradename !== '') {
        $display_name = $tradename;
    }

    // حفظ كلمة مرور افتراضية مشفرة إذا كان عمود password_hash لا يقبل القيم الفارغة
    $default_password_hash = password_hash('123456', PASSWORD_DEFAULT);

    $query = "INSERT INTO `users` (
                `role`,
                `first_name`,
                `last_name`,
                `display_name`,
                `email`,
                `password_hash`,
                `phone`,
                `country`,
                `city`,
                `business_name`
              ) VALUES (
                '$role',
                '$fname',
                '$lname',
                '$display_name',
                '$email',
                '$default_password_hash',
                '$phone',
                '$country',
                '$city',
                '$tradename'
              )";

    $result = mysqli_query($con, $query);

    if ($result) {
        echo 1;
    } else {
        echo mysqli_error($con);
    }
}
?>