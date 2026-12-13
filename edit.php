<?php include('test.php'); ?>

<?php
$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$customer_id = (int)($_GET['id'] ?? 0);
$sql = "SELECT * FROM `users` WHERE `id` = $customer_id LIMIT 1";
$result = mysqli_query($con, $sql);
$customer = $result ? (mysqli_fetch_assoc($result) ?? []) : [];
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
          <a class="Dashboard2" href="tables-basic.php">/ كل الزبائن</a>
          <a class="Dashboard2" href="#">/ تعديل التفاصيل</a>
        </div>
      </nav>

      <div class="modal-content edit">
        <div class="modal-header">
          <p class="newcustomer edit">تعديل التفاصيل</p>
        </div>

        <form method="POST" action="javascript:void(0);" onsubmit="return false;" id="savecustomer_form2" enctype="multipart/form-data">
          <input type="hidden" name="id" id="edit_customer_id" value="<?= (int)($customer['id'] ?? $customer_id) ?>" />

          <div class="modal-body">
            <div class="tit">
              <p class="cntct">الإتصال الرئيسي</p>
              <i class="fa fa-user fa-lg contact">&nbsp;</i>
              <input
                type="text"
                placeholder="الإسم الأول"
                name="fnames"
                id="fnames"
                class="namee"
                value="<?= htmlspecialchars((string)($customer['first_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
              />
              <input
                type="text"
                placeholder="الإسم الأخير"
                name="lnames"
                id="lnames"
                class="namee"
                value="<?= htmlspecialchars((string)($customer['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
              />
            </div>

            <br>

            <label class="email email2">البريد الإلكتروني</label>
            <input
              type="email"
              placeholder="البريد الإلكتروني"
              name="emails"
              id="emails"
              class="namee3"
              value="<?= htmlspecialchars((string)($customer['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            />

            <br><br>

            <label class="email email22">رقم الهاتف</label>
            <input
              type="text"
              placeholder="رقم الهاتف"
              name="phones"
              id="phones"
              class="namee3"
              value="<?= htmlspecialchars((string)($customer['phone'] ?? $customer['mobile'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            />

            <br>
            <hr width="contain">
            <div class="tit">
              <p class="cntct">عنوان وصول الفواتير</p>
            </div>

            <label class="country">الدولة<span style="color:#ff0000">*</span></label>
            <input
              type="text"
              placeholder="الدولة المقيم فيها"
              name="countrys"
              id="countrys"
              class="namee3"
              value="<?= htmlspecialchars((string)($customer['country'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            />
            <br><br>

            <label class="Region">الولاية / المنطقة<span style="color:#ff0000">*</span></label>
            <input
              type="text"
              placeholder="المنطقة المقيم فيها"
              name="citys"
              id="citys"
              class="namee3"
              value="<?= htmlspecialchars((string)($customer['city'] ?? $customer['locality'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            />

            <div class="save">
              <button type="button" class="btn success" name="save2" id="save2">حفظ</button>
              <br><br><br>
            </div>
          </div>
        </form>
      </div>
      <br><br>
    </div>
  </div>
</div>

<script>
  $(document).ready(function () {
    $('#save2').on('click', function (e) {
      e.preventDefault();
      var country = ($('#countrys').val() || '').trim();
      var city = ($('#citys').val() || '').trim();

      if (country === '' || city === '') {
        alert('الرجاء تعبئة كافة الحقول المطلوبة!');
        return;
      }

      var data = $('#savecustomer_form2').serialize();

      $.ajax({
        type: 'POST',
        url: 'edit2.php',
        data: data,
        success: function (response) {
          var res = String(response || '').trim();
          if (res === '1' || res.toLowerCase().includes('success')) {
            alert('تم تحديث البيانات بنجاح');
            window.location.href = 'tables-basic.php';
          } else {
            alert('لم يتم تحديث البيانات: ' + res);
          }
        },
        error: function (xhr) {
          alert('حدث خطأ في الاتصال: ' + xhr.status);
        }
      });
    });
  });
</script>