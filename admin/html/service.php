<?php include('test.php'); ?>
<head>
<title>كل الخدمات</title>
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
              <a class="Dashboard2" href="#">/  الخدمات </a>
              <a class="Dashboard2" href="#">/  كل الخدمات</a>
            </div>

            <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input id="searchservice"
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
                        <th class="tablename">الخدمة</th>
                        <th class="tableaddress">مدة الخدمة</th>
                        <th class="tableaddress">كم تتقاضى مقابل الخدمة</th>
                        <th><input type="checkbox" name="checkboxall" id="checkboxallcustomer" class="check_all_btn"></th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php
                      $con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
                      $sql = "SELECT * FROM services";
                      $result = mysqli_query($con, $sql);
                      while ($row = mysqli_fetch_array($result)) {
                      ?>
                        <tr data-id="<?= (int)$row['id'] ?>">
                          <td><?= htmlspecialchars($row["title"]) ?></td>
                          <td><?= htmlspecialchars($row["duration_minutes"]) ?></td>
                          <td><?= htmlspecialchars($row["standard_price"]) ?></td>
                          <td><input type="checkbox" name="checkbox" value="<?php echo (int)$row['id']; ?>" id="checkboxcustomer" class="check_all_btn"></td>
                          <td>
                            <div class="dropdown">
                              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                              </button>
                              <div class="dropdown-menu">
                                <a class="dropdown-item" id="myBtn1" href="editservice.php?id=<?= (int)$row['id'] ?>"><i class="bx bx-edit-alt me-2"></i> تعديل</a>
                                <a class="dropdown-item delete_selected" data-id="<?= (int)$row['id'] ?>" href="javascript:void(0);"><i class="bx bx-trash me-2"></i> حذف</a>
                              </div>
                            </div>
                          </td>
                        </tr>
                      <?php
                      }
                      ?>
                    </tbody>

                    <script>
                      $('#Delete').on('click', function() {
                        if (confirm('هل أنت متأكد من حذف جميع البيانات')) {
                          $.ajax({
                            type: 'post',
                            data: { delete_all: 1 },
                            url: 'deleteservice.php',
                            success: function() {
                              $('#table tbody tr').css('background', '#f0f0f0');
                              $('#table tbody').html('<tr><td colspan="5">لا يوجد تفاصيل</td></tr>');
                            }
                          });
                        }
                      });

                      $('#checkboxallcustomer').click(function(event) {
                        var checked = this.checked;
                        $('#table tbody input[name="checkbox"]').each(function() {
                          this.checked = checked;
                        });
                      });
                    </script>

                    <script>
                      $(document).on('click', '.delete_selected', function(e) {
                        e.preventDefault();

                        var ids = [];
                        var rowId = $(this).data('id');

                        if (rowId) {
                          ids.push(String(rowId));
                        } else {
                          $('#table tbody input[name="checkbox"]:checked').each(function() {
                            ids.push(String($(this).val()));
                          });
                        }

                        if (ids.length === 0) {
                          alert('الرجاء تحديد عنصر واحد على الأقل للحذف.');
                          return;
                        }

                        if (confirm('هل أنت متأكد من حذف التفاصيل المحددة؟')) {
                          $.ajax({
                            type: 'post',
                            data: {
                              delete_selected: 1,
                              ids: ids
                            },
                            url: 'deleteservice.php',
                            success: function() {
                              ids.forEach(function(id) {
                                var $row = $('#table tbody tr[data-id="' + id + '"]');
                                $row.css('background', '#f0f0f0').fadeOut('slow', function() {
                                  $(this).remove();
                                  if ($('#table tbody tr').length === 0) {
                                    $('#table tbody').html('<tr><td colspan="5">لا يوجد تفاصيل</td></tr>');
                                  }
                                });
                              });
                            }
                          });
                        }
                      });
                    </script>

                    <script>
                      $('#searchservice').on('blur', function() {
                        var keyword = $(this).val();
                        $.ajax({
                          type: 'post',
                          data: { keyword: keyword },
                          url: 'searchservice.php',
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