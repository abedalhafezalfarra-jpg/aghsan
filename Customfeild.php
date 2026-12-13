<?php include('test.php'); ?>
<head>
<title>حقل مخصص</title>
</head>
    <!-- Layout wrapper -->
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
              <a class="Dashboard2" href="#">/  الإعدادات </a>
              <a class="Dashboard2" href="#">/ حقل مخصص</a>
            </div>

            <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input
                  id="searchcustomfeild"
                  type="text"
                  class="form-control border-0 shadow-none"
                  placeholder=" البحث.."
                  aria-label=" البحث  ..."
                />
              </div>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->

            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="col-lg-4 col-md-6">
                <div class="mt-3">
                  <a data-v-2645087b="" class="btn btn-outline btn-primary newCustomfeild" href="newCustomFeild.php">
                    <span data-v-2645087b="" class="fa fa-plus hidden-sm hidden-xs"></span>
                    <button id="myBtn" type="button">إنشاء جديد</button>
                  </a>
                  <a href="javascript:;" name="Delete" class="btn btn-outline btn-primary deleteAll" id="Delete"><i class="bx bx-trash me-2"></i>حذف الجميع</a>
                  <a href="javascript:;" class="btn btn-outline btn-primary delete_selected">حذف المحدد</a>
                </div>
              </div>

              <!-- Basic Bootstrap Table -->
              <div class="card">
                <div class="table-responsive text-nowrap">
                  <table class="table" id="table">
                    <thead>
                      <tr>
                        <th class="tablename">الاسم</th>
                        <th class="tableaddress">الوصف</th>
                        <th><input type="checkbox" name="checkboxall" id="checkboxallcustomer" class="check_all_btn"></th>
                        <th></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
                      if ($con) {
                        mysqli_set_charset($con, 'utf8mb4');
                        $sql = "SELECT * FROM `custom_fields` ORDER BY `id` DESC";
                        $result = mysqli_query($con, $sql);
                        if ($result) {
                          while ($row = mysqli_fetch_assoc($result)) {
                      ?>
                        <tr>
                          <td><?= htmlspecialchars($row["field_label"] ?? '') ?></td>
                          <td><?= htmlspecialchars($row["helper_text"] ?? '') ?></td>
                          <td><input type="checkbox" name="checkbox" value="<?php echo (int)$row['id']; ?>" id="checkboxcustomer" class="check_all_btn"></td>
                          <td>
                            <div class="dropdown">
                              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                              </button>
                              <div class="dropdown-menu">
                                <a class="dropdown-item" id="myBtn1" href="editcustom.php?id=<?= (int)$row['id'] ?>"><i class="bx bx-edit-alt me-2"></i> تعديل</a>
                                <a class="dropdown-item delete_selected" id="<?= (int)$row['id'] ?>" href="javascript:void(0);"><i class="bx bx-trash me-2"></i> حذف</a>
                              </div>
                            </div>
                          </td>
                        </tr>
                      <?php
                          }
                        }
                      }
                      ?>
                    </tbody>

                    <script>
                      $('#Delete').on('click', function() {
                        if (confirm('هل أنت متأكد من حذف جميع البيانات')) {
                          $.ajax({
                            type: 'post',
                            data: 'delete_all=1',
                            url: 'deletecustomfeild.php',
                            success: function() {
                              $('#table tbody tr').css('background', '#f0f0f0');
                              $('#table tbody').append('<tr><td colspan="4">لا يوجد تفاصيل</td></tr>');
                              $('#table tbody tr').hide("slow");
                            }
                          });
                        }
                      });

                      $('#checkboxallcustomer').click(function(event) {
                        var checked = this.checked;
                        $(':checkbox').each(function() {
                          this.checked = checked;
                        });
                      });
                    </script>

                    <script>
                      $('.delete_selected').on('click', function() {
                        var checkboxes = document.querySelectorAll('input[name="checkbox"]:checked');
                        var ids = [];
                        var selected_id = $(this).attr('id');
                        if (selected_id && typeof(selected_id) != 'undefined') {
                          ids.push(selected_id);
                        } else {
                          for (var i = 0; i < checkboxes.length; i++) {
                            ids.push(checkboxes[i].value);
                          }
                        }

                        if (confirm('هل أنت متأكد من حذف التفاصيل المحددة؟')) {
                          $.ajax({
                            type: 'post',
                            data: 'delete_selected=1' + '&ids=' + ids,
                            url: 'deletecustomfeild.php',
                            success: function(data) {
                              $('#table tbody tr').css('background', '#f0f0f0');
                              $('#table tbody tr').hide("slow");
                            }
                          });
                        }
                      });
                    </script>

                    <script>
                      $('#searchcustomfeild').on('blur', function() {
                        var keyword = $(this).val();
                        $.ajax({
                          type: 'post',
                          data: 'keyword=' + keyword,
                          url: 'searchcustomfeild.php',
                          success: function(html) {
                            $('#table tbody').html(html);
                          }
                        });
                      });
                    </script>
                  </table>
                </div>
              </div>
              <!--/ Basic Bootstrap Table -->
            </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <br> <br> <br>
              </div>
            </footer>
            <!-- / Footer -->

            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
      </div>
    </div>

    <style>
      input#checkbox, input#checkboxallcustomer {
        cursor: pointer !important;
      }
      a.btn.btn-outline.btn-primary.delete_selected {
        margin-right: 498px;
        margin-top: -114px;
      }
      .col-lg-4.col-md-6 {
        margin-right: 85px;
      }
      a#Delete {
        margin-right: 258px;
        margin-top: -69px;
      }
      th.tableaddress, th.adress2 {
        font-family: system-ui !important;
        font-size: 16px;
        font-weight: bolder !important;
      }
    </style>