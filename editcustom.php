<?php include('test.php'); ?>
<?php
$con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (!$con) {
    die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
}
mysqli_set_charset($con, 'utf8mb4');

$customer_id = (int)($_GET['id'] ?? 0);
$sql = "SELECT * FROM `customfeild` WHERE `id` = $customer_id LIMIT 1";
$result = mysqli_query($con, $sql);
$customer = $result ? (mysqli_fetch_assoc($result) ?? []) : [];
?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <div class="layout-page">
      <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
          <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bx bx-menu bx-sm"></i>
          </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
          <a class="Dashboard2" href="#">/ الإعدادات</a>
          <a class="Dashboard2" href="#">/ تعديل حقل</a>
        </div>

        <div class="navbar-nav align-items-center">
          <div class="nav-item d-flex align-items-center">
            <i class="bx bx-search fs-4 lh-0"></i>
            <input
              id="searchcustomfeild"
              type="text"
              class="form-control border-0 shadow-none"
              placeholder="البحث.."
              aria-label="البحث..."
            />
          </div>
        </div>
      </nav>

      <div class="newCustomFeild">
        <p class="addFeild">تعديل حقل</p>
        <form method="POST" action="javascript:void(0);" onsubmit="return false;" id="savecustomer_form2" enctype="multipart/form-data">
          <input type="hidden" name="id" id="custom_id" value="<?= (int)($customer['id'] ?? $customer_id) ?>">
          <div class="tit">
            <p class="cntct feild1">اسم المجال</p>
            <input
              type="text"
              name="namee"
              id="namee"
              class="namee feild"
              placeholder="اسم المجال"
              value="<?= htmlspecialchars((string)($customer['namee'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            />

            <p class="cntct feild2">نص توضيحي</p>
            <input
              type="text"
              name="descriptions"
              id="descriptions"
              class="namee feild2"
              value="<?= htmlspecialchars((string)($customer['descriptions'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
            />

            <div class="save save2">
              <button type="button" class="btn success" name="savecustom" id="savecustom">حفظ</button>
            </div>
            <br><br>
          </div>
        </form>
      </div>
    </div>
    <br>
  </div>
</div>

<script>
  $(document).ready(function () {
    $('#savecustom').on('click', function (e) {
      e.preventDefault();
      var name = ($('#namee').val() || '').trim();
      var description = ($('#descriptions').val() || '').trim();

      if (name === '' || description === '') {
        alert('الرجاء تعبئة كافة الحقول المطلوبة!');
        return;
      }

      var data = $('#savecustomer_form2').serialize();

      $.ajax({
        type: 'POST',
        url: 'editcustom2.php',
        data: data,
        success: function (response) {
          var res = String(response || '').trim();
          if (res === '1') {
            alert('تم تحديث البيانات بنجاح');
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

<style>
  .addFeild {
    font-size: 30px;
    color: #000000bd;
    font-weight: bold;
    margin-right: 40px;
    margin-top: 50px;
  }
  p.cntct.feild1 {
    color: #000000bd;
    font-size: 23px;
    font-weight: bold;
  }
  input#feildnames {
    width: 497px;
    border-radius: 9px;
    margin-right: 30px;
    margin-top: 3px;
    height: 55px !important;
  }
  .tit {
    margin-right: 94px;
    margin-top: 40px;
  }
  p.cntct.feild2 {
    color: #000000bd;
    font-size: 23px;
    font-weight: bold;
    margin-top: 35px;
  }
  input#feildnames2 {
    width: 500px;
    border-radius: 9px;
    margin-right: 30px;
    margin-top: 3px;
    height: 300px !important;
  }
  .form-select {
    width: 53% !important;
    margin-right: 31px;
  }
</style>