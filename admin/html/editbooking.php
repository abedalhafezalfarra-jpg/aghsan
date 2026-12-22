<?php include('test.php'); ?>
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <?php
    if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') { $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql'); } else { $con = mysqli_connect('sql209.infinityfree.com', 'if0_43604047', 'Abed8085724', 'if0_43604047_aghsan'); }
    if (!$con) {
        die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
    }
    mysqli_set_charset($con, 'utf8mb4');

    $booking_id = (int)($_GET['id'] ?? 0);
    $sql = "SELECT * FROM `bookings` WHERE `id` = $booking_id LIMIT 1";
    $result = mysqli_query($con, $sql);
    $booking = $result ? (mysqli_fetch_assoc($result) ?? []) : [];

    $customer_full_name = trim(($booking['customer_first_name'] ?? '') . ' ' . ($booking['customer_last_name'] ?? ''));
    $location_full = trim(($booking['booking_city'] ?? '') . ' ' . ($booking['booking_address'] ?? ''));
    $booking_date = !empty($booking['start_datetime']) ? date('Y-m-d', strtotime($booking['start_datetime'])) : '';
    ?>
    <div class="layout-page">
      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
          <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
          </a>
        </div>
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
          <a class="Dashboard2" href="#">/ حجز</a>
        </div>

        <div class="navbar-nav align-items-center">
          <div class="nav-item d-flex align-items-center">
            <i class="bx bx-search fs-4 lh-0"></i>
            <input
              type="text"
              class="form-control border-0 shadow-none"
              placeholder="البحث.."
              aria-label="البحث..."
            />
          </div>
        </div>
      </nav>

      <div class="content-wrapper">
        <div class="modal-content edit">
          <div class="modal-header">
            <p class="newcustomer edit">تعديل الحجز</p>
          </div>

          <form method="POST" action="javascript:void(0);" onsubmit="return false;" id="savebook_form" enctype="multipart/form-data">
            <input type="hidden" name="id" id="booking_id" value="<?= (int)($booking['id'] ?? $booking_id) ?>" />
            <div class="modal-body">
              <div class="tit">
                <p class="cntct feild1">الزبون</p>
                <input type="text" name="customer" id="customer" class="namee feild" value="<?= htmlspecialchars($customer_full_name, ENT_QUOTES, 'UTF-8') ?>" />

                <p class="cntct feild2">الموقع</p>
                <input type="text" name="locations" id="locations" class="namee feild2" value="<?= htmlspecialchars($location_full, ENT_QUOTES, 'UTF-8') ?>" />

                <p class="cntct feild2">الخدمة</p>
                <input type="text" name="services" id="services" class="namee feild2" value="<?= htmlspecialchars((string)($booking['service_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />

                <div class="checklists">
                  <hr>
                  <label>تاريخ الحجز</label>
                  <input type="date" name="dates" id="dates" class="namee feild2" value="<?= htmlspecialchars($booking_date, ENT_QUOTES, 'UTF-8') ?>" />
                  <br>
                  <label>العامل الذي سيقوم بتنفيذ الحجز</label>
                  <br>
                  <input id="iid" type="text" name="feildworker" class="namee feild2" value="<?= htmlspecialchars((string)($booking['fieldworker_id'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" />
                  <br>
                  <label class="notes">ملاحظات</label>
                  <textarea class="notes" name="notes" id="notes" cols="50" rows="3"><?= htmlspecialchars((string)($booking['notes'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>

                  <button class="btn btn-primary" type="button" name="savebook" id="savebook">حفظ</button>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  .nav-item.d-flex.align-items-center {
    margin-right: -178px;
    background-color: #eee;
    border-radius: 5px;
    margin-top: 3px;
    height: 50px;
  }
  .form-control.border-0.shadow-none {
    background-color: #eee;
    padding: 0px;
  }
  .modal-content.edit {
    margin-left: 806px !important;
  }
  .checklists {
    height: 500px;
    border: solid 2px #eeeeee;
    border-radius: 15px;
    margin-bottom: 20px;
  }
  .checklists p {
    margin: 30px;
  }
  .checklists hr {
    margin-right: 5%;
    width: 90%;
  }
  .checklists label,
  input {
    margin: 20px 30px;
  }
  .checklists .check input,
  label {
    margin: 1px;
  }
  .checklists .check .eamil {
    margin-right: 300px;
  }
  .checklists textarea {
    margin: 0px 170px;
    border-radius: 10px;
  }
  .checklists button {
    margin-right: 300px;
    margin-top: 10px;
    padding: 10px 10px;
    width: 80px;
    color: #46a049;
    border: solid 2px #46a049;
  }
  .checklists #notes {
    margin-top: 0px;
  }
  .checklists #iid {
    margin-right: 170px;
  }
  input.namee {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    margin-top: -12px;
  }
  form.names2 {
    margin-right: 62px;
    margin-top: -45px;
  }
  input.namee2 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 420px;
    margin-right: 7px;
    margin-top: -15px;
  }
  form.names3 {
    margin-right: 87px;
    margin-top: -45px;
    font-family: Arial, Helvetica, sans-serif;
  }
  input.namee3 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 420px;
    margin-right: 7px;
    margin-top: -15px;
  }
  form.names4 {
    margin-right: 87px;
    margin-top: -45px;
    font-family: system-ui;
  }
  input.namee4 {
    height: 45px;
    border: outset;
    border-color: #efebeb;
    width: 418px;
    margin-right: 7px;
    margin-top: -15px;
    border-radius: 5px;
  }
  label.country {
    margin-right: 110px;
    margin-top: 15px;
    font-family: system-ui;
  }
  .success {
    background-color: #46a049;
    width: 97px;
    font-size: 22px;
  }
  .success:hover {
    background-color: #5cb85c;
  }
  button.btn.success {
    color: beige;
    margin-top: 11px !important;
    margin-right: 466px;
  }
  input#fname {
    margin-right: 20px;
    width: 197px;
    border-radius: 6px;
  }
</style>

<script>
  $(document).ready(function () {
    $('#savebook').on('click', function (e) {
      e.preventDefault();

      var customer = ($('#customer').val() || '').trim();
      var locationVal = ($('#locations').val() || '').trim();
      var services = ($('#services').val() || '').trim();

      if (customer === '' || locationVal === '' || services === '') {
        alert('الرجاء تعبئة كافة الحقول المطلوبة!');
        return;
      }

      var data = $('#savebook_form').serialize();

      $.ajax({
        type: 'POST',
        url: 'editbooking2.php',
        data: data,
        success: function (response) {
          var res = String(response || '').trim();
          if (res === '1') {
            alert('تم تحديث الحجز بنجاح');
            window.location.href = 'booking.php';
          } else {
            alert('لم يتم تحديث الحجز: ' + res);
          }
        },
        error: function (xhr) {
          alert('حدث خطأ في الاتصال: ' + xhr.status);
        }
      });
    });
  });
</script>