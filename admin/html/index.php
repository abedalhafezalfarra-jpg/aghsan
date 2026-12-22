<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') {
    $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
} else {
    $con = mysqli_connect('sql209.infinityfree.com', 'if0_43604047', 'Abed8085724', 'if0_43604047_aghsan');
}

if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

// إحصائيات عامة من قاعدة البيانات
$totalBookings = 0;
$res = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `bookings`");
if ($res && $row = mysqli_fetch_assoc($res)) {
    $totalBookings = (int)$row['cnt'];
}

$totalFieldworkers = 0;
$res = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `users` WHERE `role` = 'fieldworker' AND `is_deleted` = 0");
if ($res && $row = mysqli_fetch_assoc($res)) {
    $totalFieldworkers = (int)$row['cnt'];
}

$totalCustomers = 0;
$res = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `users` WHERE `role` = 'customer' AND `is_deleted` = 0");
if ($res && $row = mysqli_fetch_assoc($res)) {
    $totalCustomers = (int)$row['cnt'];
}

$totalServices = 0;
$res = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `services`");
if ($res && $row = mysqli_fetch_assoc($res)) {
    $totalServices = (int)$row['cnt'];
}

// توزيع الحجوزات (اليوم / غداً / قادم)
$todayBookings = 0;
$tomorrowBookings = 0;
$upcomingBookings = 0;

$resToday = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `bookings` WHERE DATE(`start_datetime`) = CURDATE()");
if ($resToday && $row = mysqli_fetch_assoc($resToday)) {
    $todayBookings = (int)$row['cnt'];
}

$resTomorrow = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `bookings` WHERE DATE(`start_datetime`) = DATE_ADD(CURDATE(), INTERVAL 1 DAY)");
if ($resTomorrow && $row = mysqli_fetch_assoc($resTomorrow)) {
    $tomorrowBookings = (int)$row['cnt'];
}

$resUpcoming = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM `bookings` WHERE DATE(`start_datetime`) > DATE_ADD(CURDATE(), INTERVAL 1 DAY)");
if ($resUpcoming && $row = mysqli_fetch_assoc($resUpcoming)) {
    $upcomingBookings = (int)$row['cnt'];
}

// جلب أحدث الحجوزات
$recentBookings = [];
$resRecent = mysqli_query($con, "SELECT `id`, `service_id`, `customer_first_name`, `customer_last_name`, `booking_city`, `booking_address`, `start_datetime` FROM `bookings` ORDER BY `id` DESC LIMIT 6");
if ($resRecent) {
    while ($row = mysqli_fetch_assoc($resRecent)) {
        $recentBookings[] = $row;
    }
}

// جلب قائمة الموظفين
$fieldworkers = [];
$resWorkers = mysqli_query($con, "SELECT `first_name`, `last_name`, `display_name`, `email`, `phone`, `address` FROM `users` WHERE `role` = 'fieldworker' AND `is_deleted` = 0 ORDER BY `id` DESC LIMIT 5");
if ($resWorkers) {
    while ($row = mysqli_fetch_assoc($resWorkers)) {
        $fieldworkers[] = $row;
    }
}

include('test.php');
?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <div class="layout-page">
      <!-- Navbar -->
      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
          <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
          </a>
        </div>
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
        </div>
      </nav>
      <!-- / Navbar -->

      <!-- Content wrapper -->
      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

          <!-- بطاقة الترحيب والهوية البصرية -->
          <div class="card mb-4 overflow-hidden" style="background: linear-gradient(120deg, #dcead3 0%, #eef5ea 60%, #f8fbf6 100%); border: 1px solid #c9dec0;">
            <div class="card-body py-4">
              <div class="row align-items-center">
                <div class="col-lg-8">
                  <span class="badge bg-success mb-2" style="font-size: 12px;">نظام إدارة أغصان</span>
                  <h3 class="mb-2" style="color: #183a1d; font-weight: 700;">مرحباً بك في لوحة التحكم الرئيسية</h3>
                  <p class="mb-0" style="color: #3d5240; font-size: 15px; line-height: 1.7;">
                    متابعة فورية لحركة الحجوزات اليومية، المواعيد القادمة، بيانات الزبائن والخدمات، وفريق العمل الميداني في مكان واحد.
                  </p>
                </div>
                <div class="col-lg-4 d-none d-lg-flex justify-content-end">
                  <div class="p-3 rounded-3 text-center" style="background: rgba(255,255,255,0.75); border: 1px solid #c4dab9; min-width: 190px;">
                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" class="mb-2">
                      <circle cx="32" cy="32" r="28" fill="#e3f1dc"/>
                      <path d="M32 46V24" stroke="#2e7d32" stroke-width="3.5" stroke-linecap="round"/>
                      <path d="M32 34C24 34 19 29 19 22C26 22 32 27 32 34Z" fill="#4caf50"/>
                      <path d="M32 30C40 30 45 25 45 18C38 18 32 23 32 30Z" fill="#2e7d32"/>
                    </svg>
                    <div style="font-weight: 700; color: #1b3b1e; font-size: 14px;">أغصان للخدمات</div>
                    <div style="color: #5a6d5c; font-size: 12px;">إدارة متكاملة للحجوزات</div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- بطاقات الإحصائيات الأربع -->
          <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card h-100" style="border-right: 4px solid #2e7d32;">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <span class="text-muted d-block mb-1">إجمالي الحجوزات</span>
                    <h3 class="mb-0" style="font-weight: 700; color: #1b3b1e;"><?= $totalBookings ?></h3>
                  </div>
                  <div class="avatar flex-shrink-0">
                    <span class="avatar-initial rounded bg-label-success"><i class="bx bx-calendar-check fs-4"></i></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card h-100" style="border-right: 4px solid #696cff;">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <span class="text-muted d-block mb-1">الموظفين</span>
                    <h3 class="mb-0" style="font-weight: 700; color: #1b3b1e;"><?= $totalFieldworkers ?></h3>
                  </div>
                  <div class="avatar flex-shrink-0">
                    <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-user fs-4"></i></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card h-100" style="border-right: 4px solid #03c3ec;">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <span class="text-muted d-block mb-1">الزبائن</span>
                    <h3 class="mb-0" style="font-weight: 700; color: #1b3b1e;"><?= $totalCustomers ?></h3>
                  </div>
                  <div class="avatar flex-shrink-0">
                    <span class="avatar-initial rounded bg-label-info"><i class="bx bx-group fs-4"></i></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-md-3 col-sm-6 mb-3">
              <div class="card h-100" style="border-right: 4px solid #ffab00;">
                <div class="card-body d-flex align-items-center justify-content-between">
                  <div>
                    <span class="text-muted d-block mb-1">الخدمات</span>
                    <h3 class="mb-0" style="font-weight: 700; color: #1b3b1e;"><?= $totalServices ?></h3>
                  </div>
                  <div class="avatar flex-shrink-0">
                    <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-briefcase fs-4"></i></span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- صف توزيع المواعيد + فريق العمل -->
          <div class="row mb-4">
            <div class="col-lg-5 mb-3">
              <div class="card h-100">
                <h5 class="card-header">جدولة الحجوزات حسب الوقت</h5>
                <div class="card-body">
                  <div class="d-flex align-items-center justify-content-between p-3 mb-3 rounded" style="background: #f3f8f1;">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bx bx-sun fs-4 text-success"></i>
                      <span style="font-weight: 600;">حجوزات اليوم</span>
                    </div>
                    <span class="badge bg-success rounded-pill" style="font-size: 14px;"><?= $todayBookings ?></span>
                  </div>

                  <div class="d-flex align-items-center justify-content-between p-3 mb-3 rounded" style="background: #f4f6ff;">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bx bx-time-five fs-4 text-primary"></i>
                      <span style="font-weight: 600;">حجوزات غداً</span>
                    </div>
                    <span class="badge bg-primary rounded-pill" style="font-size: 14px;"><?= $tomorrowBookings ?></span>
                  </div>

                  <div class="d-flex align-items-center justify-content-between p-3 rounded" style="background: #fff9ec;">
                    <div class="d-flex align-items-center gap-2">
                      <i class="bx bx-calendar-event fs-4 text-warning"></i>
                      <span style="font-weight: 600;">حجوزات قادمة</span>
                    </div>
                    <span class="badge bg-warning text-dark rounded-pill" style="font-size: 14px;"><?= $upcomingBookings ?></span>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-7 mb-3">
              <div class="card h-100">
                <h5 class="card-header">فريق العمل (الموظفين)</h5>
                <div class="table-responsive text-nowrap">
                  <table class="table table-hover">
                    <thead>
                      <tr>
                        <th>الاسم</th>
                        <th>العنوان</th>
                        <th>رقم الهاتف</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (empty($fieldworkers)): ?>
                        <tr>
                          <td colspan="3" class="text-center text-muted py-4">لا يوجد موظفون مسجلون حالياً.</td>
                        </tr>
                      <?php else: ?>
                        <?php foreach ($fieldworkers as $w): ?>
                          <?php
                            $wName = trim((string)($w['display_name'] ?? ''));
                            if ($wName === '') {
                                $wName = trim(($w['first_name'] ?? '') . ' ' . ($w['last_name'] ?? ''));
                            }
                          ?>
                          <tr>
                            <td>
                              <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-label-success me-2" style="width: 30px; height: 30px;">
                                <i class="bx bx-user"></i>
                              </span>
                              <strong><?= htmlspecialchars($wName !== '' ? $wName : 'موظف', ENT_QUOTES, 'UTF-8') ?></strong>
                            </td>
                            <td><?= htmlspecialchars((string)($w['address'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                            <td><?= htmlspecialchars((string)($w['phone'] ?? '-'), ENT_QUOTES, 'UTF-8') ?></td>
                          </tr>
                        <?php endforeach; ?>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- جدول أحدث الحجوزات -->
          <div class="card">
            <h5 class="card-header">أحدث الحجوزات</h5>
            <div class="table-responsive text-nowrap">
              <table class="table table-hover">
                <thead>
                  <tr>
                    <th>الخدمة</th>
                    <th>الزبون</th>
                    <th>الموقع</th>
                    <th>التاريخ</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($recentBookings)): ?>
                    <tr>
                      <td colspan="4" class="text-center text-muted py-4">لا توجد حجوزات حالياً.</td>
                    </tr>
                  <?php else: ?>
                    <?php foreach ($recentBookings as $b): ?>
                      <?php
                        $custName = trim(($b['customer_first_name'] ?? '') . ' ' . ($b['customer_last_name'] ?? ''));
                        $city = trim($b['booking_city'] ?? '');
                        $addr = trim($b['booking_address'] ?? '');
                        $locDisplay = ($city !== '' && $addr !== '' && $city !== $addr) ? "$city - $addr" : ($city ?: $addr);
                        $dateDisplay = !empty($b['start_datetime']) ? date('Y-m-d', strtotime($b['start_datetime'])) : '-';
                      ?>
                      <tr>
                        <td><span class="badge bg-label-success">#<?= (int)$b['service_id'] ?></span></td>
                        <td><?= htmlspecialchars($custName !== '' ? $custName : 'غير محدد', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($locDisplay !== '' ? $locDisplay : '-', ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($dateDisplay, ENT_QUOTES, 'UTF-8') ?></td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>

        </div>
        <div class="content-backdrop fade"></div>
      </div>
    </div>
  </div>
</div>