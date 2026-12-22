<?php
header('Content-Type: text/plain; charset=utf-8');

$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    http_response_code(500);
    echo 'db_error';
    exit;
}
mysqli_set_charset($con, 'utf8mb4');

if (!empty($_POST['delete_all'])) {
    if (mysqli_query($con, "DELETE FROM `services`")) {
        echo 'ok';
    } else {
        http_response_code(500);
        echo 'delete_all_error';
    }
    mysqli_close($con);
    exit;
}

if (!empty($_POST['delete_selected']) && !empty($_POST['ids']) && is_array($_POST['ids'])) {
    $ids = array_values(array_unique(array_filter(array_map('intval', $_POST['ids']), function ($v) {
        return $v > 0;
    })));

    if (count($ids) === 0) {
        http_response_code(400);
        echo 'no_ids';
        mysqli_close($con);
        exit;
    }

    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types = str_repeat('i', count($ids));
    $stmt = mysqli_prepare($con, "DELETE FROM `services` WHERE `id` IN ($placeholders)");

    if (!$stmt) {
        http_response_code(500);
        echo 'prepare_error';
        mysqli_close($con);
        exit;
    }

    mysqli_stmt_bind_param($stmt, $types, ...$ids);
    if (mysqli_stmt_execute($stmt)) {
        echo 'ok';
    } else {
        http_response_code(500);
        echo 'execute_error';
    }
    mysqli_stmt_close($stmt);
    mysqli_close($con);
    exit;
}

http_response_code(400);
echo 'invalid_request';
mysqli_close($con);