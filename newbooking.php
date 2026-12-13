<?php include('test.php'); ?>
<div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

 
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="bx bx-menu bx-sm"></i>
              </a>
            </div>
            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">

              <a class="Dashboard2" href="#">الصفحة الرئيسية</a>
              <a class="Dashboard2" href="#">/  حجز </a>


            </div>

            <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <i class="bx bx-search fs-4 lh-0"></i>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none"
                    placeholder=" البحث.."
                    aria-label=" البحث  ..." 
                  />
                </div>
              </div>
          </nav>

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

      <div class="modal-content edit">
        <div class="modal-header">
          <p class="newcustomer edit">
            إنشاءحجزجديد
          </p>

        </div>

        <form  method='POST'  id="savebook_form"  enctype="multipart/form-data">
          <div class="modal-body">
            <div class="tit">
              <p class="cntct feild1"> الزبون</p>
              <input type="text" name="customer" id="customer" class="namee feild" />



              <p class="cntct feild2">الموقع</p>
              <input type="text" name="locations" id="locations" class="namee feild2" />


              <p  class="cntct feild2">الخدمة</p>
         <!--     <input type="text" name="services" id="services" class="namee feild2" />-->
         <select  style="width:100%" name="services" id="services">
    <?php
        // اتصال بقاعدة البيانات
        $conn = mysqli_connect('localhost', 'root','', 'aghsan.sql');

        // استعلام SQL لاسترداد البيانات
        $sql = "SELECT * FROM services";

        // تنفيذ الاستعلام
        $result = mysqli_query($conn, $sql);

        // حلقة لتحميل الخيارات
        while ($row = mysqli_fetch_assoc($result)) {
          ?>
            <option value="<?= $row['id'] ?>"><?= $row['title'] ?></option>
       <?php
        }
        ?>
</select>

              <!-- <p class="cntct feild2">النماذج وقوائم المراجعة</p> -->
              <div class="checklists">
                <!-- <p>تذكير بتاريخ الخدمة التالية </p> -->
                <hr>
                <label>تاريخ الحجز</label>
                <input type="date" name="dates" id="dates" class="namee feild2" />
                <br>
                <label>العامل الذي سيقوم بتنفيذ الحجز</label>

                <br>
                <input id="iid" type="text" name="feildworker" id="feildworker" class="namee feild2" />

                <br>
                <label class="notes">ملاحظات</label>
                <textarea class="notes" name="notes" id="notes" cols="50" rows="3"></textarea>

                <button class="btn btn-primary " type="submit" name="savebook" id="savebook"> حفظ</button>


              </div>
            </div>

          </div>
              </form>
      </div>
    </div>
</div>
</div>

<script>
$(document).ready(function () {
  $('#savebook_form').on('submit', function (e) {
    e.preventDefault();

    var customer = $('#customer').val().trim();
    var location = $('#locations').val().trim();
    var services = $('#services').val();

    if (customer === '' || location === '' || services === '') {
      alert('الرجاء تعبئة كافة الحقول المطلوبة!');
      return;
    }

    var formData = $(this).serialize();

    $.ajax({
      type: 'POST',
      url: 'addbooking.php',
      data: formData,
      success: function (response) {
        if (response.trim() === '1') {
          alert('تم حفظ البيانات بنجاح');
          $('#savebook_form')[0].reset();
        } else {
          alert('لم يتم حفظ البيانات: ' + response);
        }
      },
      error: function (xhr, status, error) {
        alert('حدث خطأ في الاتصال: ' + error);
      }
    });
  });
});
</script>
    <style>
      /* .modal-content .edit{

} */

      /* .nav-item.d-flex.align-items-center {
  margin-right: -170px;
  background-color: #eee;
  border-radius: 5px;
  margin-top: 10px; 
 } */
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

      /* .modal-content .edit {
    margin-left: 700px !important;
    width: 542px;
    align-content: center;
} */
      .modal-content.edit {
       
        /* margin-left: 156px; */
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
          margin-right: 62px ;
          margin-top: -45px;
          /* font-family: Arial, Helvetica, sans-serif; */
            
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
          margin-right: 87px ;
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
          margin-right: 87px ;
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
        background-color:#46a049 ;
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
          margin-right:20px;
          /* margin-top: -83px; */
          width: 197px;
          border-radius: 6px;
      }
    </style>
    <script>



    </script>





  </div>
  </div>
  <!-- Core JS -->
  <!-- build:js assets/vendor/js/core.js -->
  <script src="../assets/vendor/libs/jquery/jquery.js"></script>
  <script src="../assets/vendor/libs/popper/popper.js"></script>
  <script src="../assets/vendor/js/bootstrap.js"></script>
  <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

  <script src="../assets/vendor/js/menu.js"></script>
  <!-- endbuild -->

  <!-- Vendors JS -->

  <!-- Main JS -->
  <script src="../assets/js/main.js"></script>

  <!-- Page JS -->
  <script src="../assets/js/pages-account-settings-account.js"></script>

  <!-- Place this tag in your head or just before your close body tag. -->
  <script async defer src="https://buttons.github.io/buttons.js"></script>
</body>

</html>