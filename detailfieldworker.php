<?php include('test.php'); ?>
<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$worker_id = (int)($_GET['id'] ?? 0);
$sql = "SELECT * FROM `users` WHERE `id` = $worker_id AND `role` = 'fieldworker' LIMIT 1";
$result = mysqli_query($con, $sql);
$worker = $result ? mysqli_fetch_assoc($result) : null;
?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <div class="layout-page">
      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
          <a class="Dashboard2" href="allfieldworker.php">/ الموظفين</a>
          <a class="Dashboard2" href="#">/ تفاصيل الموظف</a>
        </div>
      </nav>

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">تفاصيل الموظف</span></h4>

          <div class="card">
            <div class="table-responsive text-nowrap">
              <table class="table" id="table">
                <thead>
                  <tr>
                    <th class="tableaddress">الاسم الكامل</th>
                    <th class="tableaddress">الايميل</th>
                    <th class="tableaddress">رقم الهاتف / الجوال</th>
                    <th class="tableaddress">الدولة</th>
                    <th class="tableaddress">المنطقة / المدينة</th>
                    <th class="tableaddress">العنوان</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($worker) {
                    $fullName = htmlspecialchars(trim((string)($worker['first_name'] ?? '') . ' ' . (string)($worker['last_name'] ?? '')), ENT_QUOTES, 'UTF-8');
                    $email    = htmlspecialchars((string)($worker['email'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $contact  = htmlspecialchars(trim((string)($worker['phone'] ?? '') . ' ' . (string)($worker['mobile'] ?? '')), ENT_QUOTES, 'UTF-8');
                    $country  = htmlspecialchars((string)($worker['country'] ?? ''), ENT_QUOTES, 'UTF-8');
                    $area     = htmlspecialchars(trim((string)($worker['region'] ?? '') . ' ' . (string)($worker['city'] ?? '') . ' ' . (string)($worker['locality'] ?? '')), ENT_QUOTES, 'UTF-8');
                    $address  = htmlspecialchars((string)($worker['address'] ?? ''), ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td><?= $fullName ?></td>
                      <td><?= $email ?></td>
                      <td><?= $contact ?></td>
                      <td><?= $country ?></td>
                      <td><?= $area ?></td>
                      <td><?= $address ?></td>
                    </tr>
                  <?php } else { ?>
                    <tr>
                      <td colspan="6">لا توجد بيانات لهذا الموظف</td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>

          <br>
          <a href="allfieldworker.php" class="btn btn-secondary">العودة إلى الموظفين</a>
          <?php if ($worker) { ?>
            <a href="editfeildworker.php?id=<?= (int)$worker['id'] ?>" class="btn btn-primary">تعديل بيانات الموظف</a>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>