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
$worker = $result ? (mysqli_fetch_assoc($result) ?? []) : [];
?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <div class="layout-page">
      <nav
        class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar"
      >
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
          <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
          </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
          <a class="Dashboard2" href="#">/ تعديل بيانات الموظف</a>
        </div>
      </nav>

      <div class="modal-content edit">
        <div class="modal-header">
          <p class="newcustomer edit">تعديل بيانات الموظف</p>
        </div>

        <form method="POST" action="javascript:void(0);" onsubmit="return false;" class="formnew" id="form_fieldworker" novalidate>
          <input type="hidden" name="worker_id" id="worker_id" value="<?= (int)($worker['id'] ?? $worker_id) ?>">
          <input type="hidden" name="id" id="id" value="<?= (int)($worker['id'] ?? $worker_id) ?>">

          <h4 class="information">معلومات الموظف</h4><br>
          <label class="name1">الإسم الأول<span style="color:#ff0000">*</span></label>
          <input type="text" name="FirstName" id="FirstName" class="namee3" value="<?= htmlspecialchars((string)($worker['first_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <br><br>
          <label class="name2">اسم العائلة<span style="color:#ff0000">*</span></label>
          <input type="text" name="LastName" id="LastName" class="namee3" value="<?= htmlspecialchars((string)($worker['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <br><br>
          <h4 class="information">تفاصيل الإتصال</h4><br>
          <label class="email">البريد الإلكتروني<span style="color:#ff0000">*</span></label>
          <input type="email" name="Email" id="Email" class="namee3" value="<?= htmlspecialchars((string)($worker['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <br>
          <label class="phone">رقم الهاتف</label>
          <input type="text" name="PhoneNum" id="PhoneNum" class="namee3" value="<?= htmlspecialchars((string)($worker['phone'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <br>
          <label class="address">العنوان</label>
          <input type="text" name="AddressOfFieldWorker" id="AddressOfFieldWorker" class="namee3" value="<?= htmlspecialchars((string)($worker['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <br>
          <label class="phone2">هاتف الطوارئ</label>
          <input type="text" name="Phone2" id="Phone2" class="namee3" value="<?= htmlspecialchars((string)($worker['mobile'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
          <br>
        </form>

        <div style="margin-top: 12px;">
          <button class="btn btn-primary" type="button" id="btn_save_worker_final">حفظ</button>
        </div>

        <br><br>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    function bindSaveWorker() {
      var btn = document.getElementById('btn_save_worker_final');
      if (!btn || btn.dataset.bound === '1') return;
      btn.dataset.bound = '1';

      btn.addEventListener('click', function (e) {
        e.preventDefault();
        e.stopImmediatePropagation();

        var firstNameEl = document.getElementById('FirstName');
        var lastNameEl = document.getElementById('LastName');
        var emailEl = document.getElementById('Email');

        var firstName = firstNameEl ? firstNameEl.value.trim() : '';
        var lastName = lastNameEl ? lastNameEl.value.trim() : '';
        var email = emailEl ? emailEl.value.trim() : '';

        if (firstName === '' || lastName === '' || email === '') {
          alert('الرجاء تعبئة كافة الحقول المطلوبة!');
          return;
        }

        var params = new URLSearchParams();
        params.append('id', (document.getElementById('id')?.value || '').trim());
        params.append('worker_id', (document.getElementById('worker_id')?.value || '').trim());
        params.append('FirstName', firstName);
        params.append('LastName', lastName);
        params.append('Email', email);
        params.append('PhoneNum', (document.getElementById('PhoneNum')?.value || '').trim());
        params.append('AddressOfFieldWorker', (document.getElementById('AddressOfFieldWorker')?.value || '').trim());
        params.append('Phone2', (document.getElementById('Phone2')?.value || '').trim());

        fetch('editfeildworker2.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
          },
          body: params.toString()
        })
          .then(function (r) { return r.text(); })
          .then(function (txt) {
            var clean = txt.trim();
            if (clean === '1') {
              alert('تم تعديل بيانات الموظف بنجاح');
              window.location.href = 'allfieldworker.php';
            } else {
              alert(clean);
            }
          })
          .catch(function (err) {
            alert('خطأ في الاتصال: ' + err);
          });
      }, true);
    }

    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', bindSaveWorker);
    } else {
      bindSaveWorker();
    }
  })();
</script>