<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$search = mysqli_real_escape_string($con, trim($_POST['search'] ?? $_GET['search'] ?? ''));

if ($search !== '') {
    $sql = "SELECT * FROM `users`
            WHERE `role` = 'fieldworker'
              AND (`first_name` LIKE '%$search%'
                   OR `last_name` LIKE '%$search%'
                   OR `display_name` LIKE '%$search%'
                   OR `email` LIKE '%$search%'
                   OR `address` LIKE '%$search%')
            ORDER BY `id` DESC";
} else {
    $sql = "SELECT * FROM `users` WHERE `role` = 'fieldworker' ORDER BY `id` DESC";
}

$result = mysqli_query($con, $sql);
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $fullName = htmlspecialchars((string)($row['first_name'] ?? '') . ' ' . (string)($row['last_name'] ?? ''), ENT_QUOTES, 'UTF-8');
        $email    = htmlspecialchars((string)($row['email'] ?? ''), ENT_QUOTES, 'UTF-8');
        $address  = htmlspecialchars((string)($row['address'] ?? ''), ENT_QUOTES, 'UTF-8');
        $id       = (int)($row['id'] ?? 0);
?>
<tr>
  <td><?= $fullName ?></td>
  <td><?= $email ?></td>
  <td><?= $address ?></td>
  <td><input type="checkbox" name="checkbox" value="<?= $id ?>" id="checkboxcustomer" class="check_all_btn"></td>
  <td>
    <div class="dropdown">
      <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
        <i class="bx bx-dots-vertical-rounded"></i>
      </button>
      <div class="dropdown-menu">
        <a class="dropdown-item" id="myBtn1" href="editfeildworker.php?id=<?= $id ?>"><i class="bx bx-edit-alt me-2"></i> تعديل</a>
        <a class="dropdown-item delete_selected" id="<?= $id ?>" href="javascript:void(0);"><i class="bx bx-trash me-2"></i> حذف</a>
      </div>
    </div>
  </td>
</tr>
<?php
    }
}
?>