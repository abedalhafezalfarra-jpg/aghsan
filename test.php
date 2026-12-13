<!DOCTYPE html>
<html
  lang="ar"
  class="light-style layout-menu-fixed"
  dir="rtl"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0"
    />
    <script src="https://code.jquery.com/jquery-3.6.3.min.js"></script>
    <title>Test</title>

    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="../assets/vendor/fonts/boxicons.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="../assets/vendor/css/core.css" class="template-customizer-core-css" />
    <link rel="stylesheet" href="../assets/vendor/css/theme-default.css" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />

    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
  </head>

  <body>
    <style>
      body { font-family: system-ui !important; }
      aside#layout-menu { right: 0; }
      .layout-page {
        margin-right: 290px;
        margin-left: 0;
        width: 266px;
        padding-left: 40px !important;
        margin-top: -12px !important;
      }
      nav#layout-navbar {
        width: 1017px;
        height: 100px;
        margin-right: -5px;
      }
      a.Dashboard2 {
        color: black;
        margin-top: 9px;
        font-size: 18px;
        font-weight: 700;
        margin-right: 8px;
        cursor: pointer;
      }
      .bg-menu-theme {
        background-color: rgb(221, 233, 213) !important;
        color: #697a8d;
      }
      .bg-menu-theme .menu-link { color: #1b1b1b; }
      .bg-menu-theme .menu-inner > .menu-item.active > .menu-link {
        color: #1a1b1a !important;
        background-color: #b4d6bd !important;
      }
      .btn-primary {
        color: #3a3838;
        background-color: #dde9d5;
        border-color: #767676;
        width: 225px;
        margin-right: 17px;
      }
      img.logo1 {
        width: 186px;
        position: fixed;
        margin-top: 18px;
      }
      a#admin1 {
        margin-top: 37px;
        margin-right: 26px;
        font-weight: 600;
        padding-bottom: 23px;
      }
      .layout-wrapper.layout-content-navbar { margin-top: -330px; }
    </style>

    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.php" class="app-brand-link">
              <img class="logo1" src="image/WhatsApp_Image_2023-02-06_at_10.31.40_PM-removebg-preview.png" alt="شعار أغصان">
            </a>
          </div>

          <li class="menu-item" id="admin2">
            <a href="javascript:void(0);" class="menu-link menu-toggle" id="admin1">
              <div>حساب المسؤول</div>
            </a>
            <ul class="menu-sub" id="aaaa">
              <li class="menu-item"><a href="accountAdmin.php" class="menu-link"><div>حسابي</div></a></li>
              <li class="menu-item"><a href="changepassword.php" class="menu-link"><div>تغيير كلمة السر</div></a></li>
              <li class="menu-item"><a href="changeemail.php" class="menu-link"><div>تغيير البريد الإلكتروني</div></a></li>
              <li class="menu-item"><a href="logout.php" class="menu-link"><div>تسجيل الخروج</div></a></li>
            </ul>
          </li>

          <ul class="menu-inner py-1">
            <li class="menu-item active">
              <a href="index.php" class="menu-link">
                <i class="menu-icon tf-icons bx bx-home-circle"></i>
                <div>الصفحة الرئيسية</div>
              </a>
            </li>

            <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="menu-icon tf-icons bx bx-layout"></i>
                <div>الحجوزات</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-button">
                  <a href="newbooking.php" class="btn btn-outline btn-primary">
                    <span class="fa fa-plus"></span> انشاء حجز جديد
                  </a>
                </li>
                <li class="menu-item"><a href="today.php" class="menu-link"><div>اليوم</div></a></li>
                <li class="menu-item"><a href="tomorrow.php" class="menu-link"><div>غداً</div></a></li>
                <li class="menu-item"><a href="future.php" class="menu-link"><div>مستقبلاً</div></a></li>
                <li class="menu-item"><a href="booking.php" class="menu-link"><div>كل الحجوزات</div></a></li>
              </ul>
            </li>

       <li class="menu-item">
              <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class="fa fa-user"></i>
                <div>الزبائن</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item"><a href="tables-basic.php" class="menu-link"><div>كل الزبائن</div></a></li>
                <li class="menu-item"><a href="add_customer_page.php" class="menu-link"><div>إضافة زبون</div></a></li>
              </ul>
            </li>

            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="fa fa-user"></i>
                <div>الموظفين</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item"><a href="allfieldworker.php" class="menu-link"><div>كل الموظفين</div></a></li>
                <li class="menu-item"><a href="add_fieldworker_page.php" class="menu-link"><div>إضافة موظف</div></a></li>
              </ul>
            </li>

            <li class="menu-item">
              <a href="calendar.php" class="menu-link">
                <i class="fa fa-calendar"></i>
                <div>التقويم</div>
              </a>
            </li>

            <li class="menu-item">
              <a href="javascript:void(0)" class="menu-link menu-toggle">
                <i class="fa fa-cog"></i>
                <div>الإعدادات</div>
              </a>
              <ul class="menu-sub">
                <li class="menu-item"><a href="add.php" class="menu-link"><div>الخدمات</div></a></li>
                <li class="menu-item"><a href="service.php" class="menu-link"><div>كل الخدمات</div></a></li>
                <li class="menu-item"><a href="Customfeild.php" class="menu-link"><div>تفاصيل الخدمة</div></a></li>
              </ul>
            </li>
          </ul>
        </aside>
      </div>
    </div>

    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <script src="../assets/js/main.js"></script>
  </body>
</html>