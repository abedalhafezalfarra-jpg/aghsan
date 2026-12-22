<?php include('test.php'); ?>

<?php
$service_id = isset($_GET['id']) ? (int)$_GET['id'] : 0; // from the url
$con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');

$service = [
    'id' => $service_id,
    'nameservice' => '',
    'description' => '',
    'price' => '',
    'time' => ''
];

if ($con && $service_id > 0) {
    $stmt = mysqli_prepare($con, "SELECT * FROM services WHERE id = ? LIMIT 1");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "i", $service_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        if ($row = mysqli_fetch_assoc($result)) {
            $service = array_merge($service, $row);
        }
        mysqli_stmt_close($stmt);
    }
}
?>

    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

              <div class="layout-page">
                <!-- Navbar -->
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
                    <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

                      <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
                      <a class="Dashboard2" href="#">/ تعديل التفاصيل</a>

                    </div>

                  </div>
                </nav>

                    <!-- Modal content -->
                    <div class="modal-content edit">
                      <div class="modal-header">
                        <p class="newcustomer edit">  تعديل التفاصيل</p>

                      </div>

                <form method="POST" id="form_service" enctype="multipart/form-data">
                      <input type="hidden" name="id" value="<?= (int)$service_id ?>">
                      <div class="marjin">
                          <div class="container">

                              <div class="row mt-5">
                                  <div class="col-md-6">

                                      <label class="label-form m-b-sm " style="font-size: 30px;color:#5cb85c">عنوان الخدمة
                                      <span style="color:#ff0000">*</span></label>
                                      <br>
                                       <input type="text" name="nameservice" id="nameservice" class="form-control classToValidate" value="<?= htmlspecialchars($service['nameservice'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                                       </div>
                                       </div>

                                      <label class="label-form m-b-sm mt-2 " id="info"
                                          style="font-size: 30px;color:#5cb85c">معلومات عن الخدمة</label>
                                          <br><br>
                                       <input name="description" id="description" class="form-control classToValidate" value="<?= htmlspecialchars($service['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />

                              <br>

                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5 " style="font-size: 20px ;color:#5cb85c"
                                              id="videoz">فيديوهات
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-2"
                                                  style="margin-top: -10px;" id="video" name="video">
                                          </label>
                                      </span>
                                  </div>
                              </div>

                              <br>

                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5  p-2 " style="font-size: 20px ;color:#5cb85c"
                                              id="as">صور
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-3"
                                                  style="margin-top: -10px;" id="photo" name="photo">
                                          </label>
                                      </span>
                                  </div>
                              </div>

                              <br>

                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5 " style="font-size: 20px ;color:#5cb85c"
                                              id="video">مرفقات
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-2"
                                                  style="margin-top: -10px;" id="attached" name="attached">
                                          </label>
                                      </span>
                                  </div>
                              </div>

                              <br>
                              <br>
                          </div>
                      </div>

                      <hr>

                      <div class="container">
                          <div class="marjin">
                              <label class="label-form m-b-sm mt-3 " style="font-size: 20px;  color:#5cb85c;">كم تتقاضى
                                  مقابل خدمتك؟
                              </label>
                              <br>
                              <input id="price" name="price" class="form-control classToValidate" value="<?= htmlspecialchars($service['price'] ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                              <div class="form-group service_duration">
                                  <label style="color:#5cb85c">مدة الخدمة</label>
                                  <br>
                                  <div class="row">
                                      <div class="col-md-6">
                                          <?php $selectedTime = $service['time'] ?? ''; ?>
                                          <select class="form-control service_time_unit" name="time" id="time">
                                              <option value="15 Min" <?= $selectedTime === '15 Min' ? 'selected' : '' ?>>15 دقيقة</option>
                                              <option value="30 Min" <?= $selectedTime === '30 Min' ? 'selected' : '' ?>>30 دقيقة</option>
                                              <option value="hour" <?= $selectedTime === 'hour' ? 'selected' : '' ?>>ساعة</option>
                                              <option value="day" <?= $selectedTime === 'day' ? 'selected' : '' ?>>يومياً</option>
                                              <option value="week" <?= $selectedTime === 'week' ? 'selected' : '' ?>>أسبوعياُ</option>
                                              <option value="fortnight" <?= $selectedTime === 'fortnight' ? 'selected' : '' ?>>كل أسبوعين</option>
                                              <option value="month" <?= $selectedTime === 'month' ? 'selected' : '' ?>>شهرياً</option>
                                          </select>
                                      </div>
                                  </div>
                                  <button type="button" class="btn success" name="saveservice" id="saveservice">حفظ</button>

                              </div>
                          </div>
                      </div>
                      </form>
</div>
</div>
</div>
</div>

<script>
$(document).ready(function() {
  $('#saveservice').on('click', function() {
    var nameservice = $('#nameservice').val().trim();
    var formElement = document.getElementById('form_service');
    var formData = new FormData(formElement);

    if (nameservice === '') {
      alert('الرجاء تعبئة كافة الحقول المطلوبة!');
      return;
    }

    $.ajax({
      type: 'POST',
      data: formData,
      url: 'editservice2.php',
      processData: false,
      contentType: false,
      success: function(data) {
        alert('' + data);
      }
    });
  });
});
</script>