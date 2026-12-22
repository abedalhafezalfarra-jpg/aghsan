<!DOCTYPE html>
<html lang="ar" class="light-style layout-menu-fixed" dir="rtl" data-theme="theme-default" data-assets-path="../assets/"
  data-template="vertical-menu-template-free">

<head>
  <meta charset="utf-8" />
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
  <title>المستقبل</title>
  <link rel="icon" type="image/x-icon" href="image/WhatsApp_Image_2023-02-06_at_10.31.40_PM-removebg-preview.png" />
  <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />
  <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
  <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="../assets/css/demo.css" />
  <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <script src="../assets/vendor/js/helpers.js"></script>
  <script src="../assets/js/config.js"></script>
</head>

<body>
  <style>
    body { font-family: system-ui !important; }
    aside#layout-menu { right: 0; }
    .layout-page { margin-right: 290px; margin-left: 0; width: 266px; padding-left: 40px !important; margin-top: -12px !important; }
    nav#layout-navbar { width: 1208px; height: 100px; margin-right: 7px; margin-top: -1px; }
    .navbar-nav.align-items-center { margin-right: 661px; }
    a.Dashboard2 { color: black; margin-top: 9px; font-size: 18px; font-weight: 700; margin-right: 8px; cursor: pointer; }
    .bg-menu-theme { background-color: rgb(221, 233, 213) !important; color: #697a8d; }
    img.logo1 { width: 186px; position: fixed; margin-top: 18px; }
    a#admin1 { margin-top: 37px; margin-right: 26px; font-weight: 600; padding-bottom: 23px; }
    .bg-menu-theme .menu-link { color: #1b1b1b; }
    .bg-menu-theme .menu-inner>.menu-item.active>.menu-link { color: #1a1b1a !important; background-color: #b4d6bd !important; }
    .btn-primary { color: #3a3838; background-color: #dde9d5; border-color: #767676; width: 225px; margin-right: 17px; }
    .form-control { display: block; width: 100%; padding: 0.4375rem 0.875rem; font-size: 0.9375rem; color: #697a8d; background-color: #eeeeee; border: 1px solid #d9dee3; border-radius: 5px; }
    .nav-item.d-flex.align-items-center { margin-right: -265px; background-color: #eeeeee; border-radius: 5px; }
    a.btn.btn-outline-success, a.btn.btn-success, a.btn.btn-outline-success.tomro, a.btn.btn-success.tomro, a.btn.btn-outline-success.fet, a.btn.btn-success.fet { margin-top: 124px; margin-right: 10px; }
    table.table.table-striped { width: 758px; border: solid 2px #eee; border-radius: 5px; margin-top: 15px; }
  </style>

  <div class="layout-wrapper layout-content-navbar">
    <div class="layout-container">
      <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
        <div class="app-brand demo">
          <a href="index.html" class="app-brand-link">
            <img class="logo1" src="image/WhatsApp_Image_2023-02-06_at_10.31.40_PM-removebg-preview.png" alt="Logo">
          </a>
        </div>
        <li class="menu-item" id="admin2">
          <a href="javascript:void(0);" class="menu-link menu-toggle" id="admin1"><div>حساب المسؤول</div></a>
          <ul class="menu-sub" id="aaaa">
            <li class="menu-item"><a href="accountAdm.php" class="menu-link"><div>حسابي</div></a></li>
            <li class="menu-item"><a href="logout.php" class="menu-link"><div>تسجيل الخروج</div></a></li>
          </ul>
        </li>
        <ul class="menu-inner py-1">
          <li class="menu-item active">
            <a href="index.html" class="menu-link"><i class="menu-icon tf-icons bx bx-home-circle"></i><div>الصفحة الرئيسية</div></a>
          </li>
          <li class="menu-item open">
            <a href="javascript:void(0);" class="menu-link menu-toggle"><i class="menu-icon tf-icons bx bx-layout"></i><div>الحجوزات</div></a>
            <ul class="menu-sub">
              <li class="menu-button"><a href="newbooking.php" class="btn btn-outline btn-primary"><span class="fa fa-plus"></span> انشاء حجز جديد</a></li>
              <li class="menu-item active"><a href="today.php" class="menu-link"><div>اليوم</div></a></li>
              <li class="menu-item"><a href="tomorrow.php" class="menu-link"><div>غداً</div></a></li>
              <li class="menu-item"><a href="future.php" class="menu-link"><div>مستقبلاً</div></a></li>
              <li class="menu-item"><a href="booking.php" class="menu-link"><div>كل الحجوزات</div></a></li>
            </ul>
          </li>
          <li class="menu-item">
            <a href="tables-basic.php" class="menu-link"><i class="fa fa-user" style="margin-left:8px;"></i><div>كل الزبائن</div></a>
          </li>
          <li class="menu-item">
            <a href="allfieldworker.php" class="menu-link"><i class="fa fa-user" style="margin-left:8px;"></i><div>الموظفين</div></a>
          </li>
          <li class="menu-item">
            <a href="add.php" class="menu-link"><i class="fa fa-cog" style="margin-left:8px;"></i><div>الخدمات</div></a>
          </li>
        </ul>
      </aside>

      <div class="layout-page">
        <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
          <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <a class="Dashboard2">مستقبلا</a>
          </div>
          <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">
              <i class="bx bx-search fs-4 lh-0"></i>
              <input type="text" class="form-control border-0 shadow-none" placeholder="البحث...">
            </div>
          </div>
        </nav>
      </div>

      <form action="" method="">
       <a href="today.php" class="btn btn-outline-success">اليوم</a>
<a href="tomorrow.php" class="btn btn-outline-success tomro">غداً</a>
<a href="future.php" class="btn btn-success fet">مستقبلاً</a>

        <table class="table table-striped">
          <thead>
            <tr>
              <th>الخدمة</th>
              <th>العامل</th>
              <th>الزبون</th>
              <th>المدينة والعنوان</th>
              <th><input type="checkbox" id="checkboxallcustomer"></th>
              <th>إجراءات</th>
            </tr>
          </thead>
          <tbody>
            <?php
            
    $con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
       $after_tomorrow = date('Y-m-d', strtotime('+2 days'));
$sql = "SELECT * FROM bookings WHERE DATE(start_datetime) >= '$after_tomorrow'";
$result = mysqli_query($con, $sql);
while ($row = mysqli_fetch_assoc($result)) {
?>
  <tr>
    <td><?= $row["service_id"] ?? '' ?></td>
    <td><?= $row["fieldworker_id"] ?? '' ?></td>
    <td><?= ($row["customer_first_name"] ?? '') . " " . ($row["customer_last_name"] ?? '') ?></td>
    <td><?= ($row["booking_city"] ?? '') . " " . ($row["booking_address"] ?? '') ?></td>
    <td><input type="checkbox" name="checkbox" value="<?= $row['id'] ?? '' ?>"></td>
    <td>
      <a class="btn btn-sm btn-outline-primary" href="editbooking.php?id=<?= $row['id'] ?? '' ?>">تعديل</a>
    </td>
  </tr>
<?php } ?>
          </tbody>
        </table>
      </form>
    </div>
  </div>

  <script src="../assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../assets/vendor/libs/popper/popper.js"></script>
  <script src="../assets/vendor/js/bootstrap.js"></script>
  <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
  <script src="../assets/vendor/js/menu.js"></script>
  <script src="../assets/js/main.js"></script>
</body>
</html>