<?php include('test.php'); ?>
<?php
$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$customer_id = (int)($_GET['id'] ?? 0);
$sql = "SELECT * FROM `users` WHERE `id` = $customer_id LIMIT 1";
$re = mysqli_query($con, $sql);
?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <div class="layout-page">
      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
          <a class="Dashboard2" href="tables-basic.php">/ كل الزبائن</a>
          <a class="Dashboard2" href="#">/ تفاصيل الزبون</a>
        </div>
      </nav>

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="card">
            <div class="table-responsive text-nowrap">
              <table class="table" id="table">
                <thead>
                  <tr>
                    <th class="tableaddress">الاسم</th>
                    <th class="tableaddress">الايميل</th>
                    <th class="tableaddress">رقم الهاتف</th>
                    <th class="tableaddress">الدولة</th>
                    <th class="tableaddress">المدينة</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($re && mysqli_num_rows($re) > 0) {
                    while ($row = mysqli_fetch_assoc($re)) {
                      $fullName = htmlspecialchars(trim((string)($row['first_name'] ?? '') . ' ' . (string)($row['last_name'] ?? '')), ENT_QUOTES, 'UTF-8');
                      $email = htmlspecialchars((string)($row['email'] ?? ''), ENT_QUOTES, 'UTF-8');
                      $phone = htmlspecialchars((string)($row['phone'] ?? $row['mobile'] ?? ''), ENT_QUOTES, 'UTF-8');
                      $country = htmlspecialchars((string)($row['country'] ?? ''), ENT_QUOTES, 'UTF-8');
                      $city = htmlspecialchars((string)($row['city'] ?? ''), ENT_QUOTES, 'UTF-8');
                  ?>
                    <tr>
                      <td><?= $fullName ?></td>
                      <td><?= $email ?></td>
                      <td><?= $phone ?></td>
                      <td><?= $country ?></td>
                      <td><?= $city ?></td>
                    </tr>
                  <?php }
                  } else { ?>
                    <tr>
                      <td colspan="5">لا توجد بيانات لهذا الزبون</td>
                    </tr>
                  <?php } ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>