<?php include('test.php'); ?>

<!-- Layout wrapper -->
<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <!-- Menu -->
    <!-- / Menu -->

    <!-- Layout container -->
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
            <a class="Dashboard2" href="#">/ كل الزبائن</a>
          </div>

          <!-- Search -->
          <div class="navbar-nav align-items-center">
            <div class="nav-item d-flex align-items-center">
              <i class="bx bx-search fs-4 lh-0"></i>
              <input
                id="search_customer"
                type="text"
                class="form-control border-0 shadow-none"
                placeholder="البحث عن الزبائن..."
                aria-label="البحث عن الزبائن..."
              />
            </div>
          </div>
          <!-- /Search -->
        </div>
      </nav>
      <!-- / Navbar -->

      <!-- Content wrapper -->
      <div class="content-wrapper">
        <!-- Content -->
        <form method="POST">
          <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">كل الزبائن</span></h4>

            <a href="javascript:;" name="Delete" class="btn btn-outline btn-primary deleteAll" id="Delete">
              <i class="bx bx-trash me-2"></i>حذف الجميع
            </a>
      
            <a href="javascript:;" class="btn btn-outline btn-primary delete_selected">حذف المحدد</a>
            <a href="add_customer_page.php" class="btn btn-primary me-2">+ إضافة زبون</a>
            <br>

            <!-- Basic Bootstrap Table -->
            <div class="card">
              <div class="table-responsive text-nowrap" style="min-height:400px">
                <table class="table" id="table">
                  <thead>
                    <tr>
                      <th class="tablename">الإسم</th>
                      <th class="tableaddress">العنوان</th>
                      <th><input type="checkbox" name="checkboxall" id="checkboxallcustomer" class="check_all_btn"></th>
                      <th></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');$sql = "SELECT * FROM users";
                    $result = mysqli_query($con,$sql);
                    if ($result && mysqli_num_rows($result) > 0) {
                      while ($row = mysqli_fetch_array($result)) {
                    ?>
                        <tr id="customer-row-<?= $row['id'] ?>">
                          <td>
                            <a href="detailcustomer.php?id=<?= $row['id'] ?>">
                              <?= $row["first_name"] . " " . $row['last_name'] ?>
                            </a>
                          </td>
                          <td><?= $row["email"] ?></td>
                          <td>
                            <input type="checkbox" name="checkbox" value="<?= $row['id']; ?>" class="check_all_btn customer-checkbox">
                          </td>
                          <td>
                            <div class="dropdown">
                              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                              </button>
                              <div class="dropdown-menu">
                                <a class="dropdown-item" href="edit.php?id=<?= $row['id'] ?>">
                                  <i class="bx bx-edit-alt me-2"></i> تعديل
                                </a>
                                <a class="dropdown-item delete_selected" data-id="<?= $row['id'] ?>" href="javascript:void(0);">
                                  <i class="bx bx-trash me-2"></i> حذف
                                </a>
                              </div>
                            </div>
                          </td>
                        </tr>
                    <?php
                      }
                    } else {
                    ?>
                      <tr id="empty-customers-row">
                        <td colspan="4">لا يوجد زبائن مضافة</td>
                      </tr>
                    <?php
                    }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
            <!--/ Basic Bootstrap Table -->
          </div>
        </form>
        <!--/ Responsive Table -->
      </div>
      <!-- / Content -->
      <br><br><br><br>
      <div class="content-backdrop fade"></div>
    </div>
    <!-- Content wrapper -->
  </div>
  <!-- / Layout page -->
</div>

<!-- Overlay -->
<div class="layout-overlay layout-menu-toggle"></div>
<!-- / Layout wrapper -->

<script>
  function checkIfTableEmpty() {
    if ($('#table tbody tr').length === 0) {
      $('#table tbody').append('<tr id="empty-customers-row"><td colspan="4">لا يوجد زبائن مضافة</td></tr>');
    }
  }

  $('#Delete').on('click', function () {
    if (confirm('هل أنت متأكد من حذف جميع الزبائن؟')) {
      $.ajax({
        type: 'POST',
        url: 'delete.php',
        data: { delete_all: 1 },
        success: function (response) {
          var res = String(response || '').trim();
          if (res === '1') {
            $('#table tbody tr').fadeOut("slow", function () {
              $(this).remove();
              checkIfTableEmpty();
            });
            $('#checkboxallcustomer').prop('checked', false);
          } else {
            alert(res);
          }
        }
      });
    }
  });

  $('#checkboxallcustomer').on('click', function () {
    $('.customer-checkbox').prop('checked', this.checked);
  });

  $(document).on('change', '.customer-checkbox', function () {
    var total = $('.customer-checkbox').length;
    var checked = $('.customer-checkbox:checked').length;
    $('#checkboxallcustomer').prop('checked', total > 0 && total === checked);
  });

  $(document).on('click', '.delete_selected', function (e) {
    e.preventDefault();
    var ids = [];
    var singleId = $(this).data('id');

    if (singleId) {
      ids.push(String(singleId));
    } else {
      $('.customer-checkbox:checked').each(function () {
        ids.push(String($(this).val()));
      });
    }

    if (ids.length === 0) {
      alert('الرجاء تحديد زبون واحد على الأقل أولاً.');
      return;
    }

    if (confirm('هل أنت متأكد من حذف العنصر المحدد؟')) {
      $.ajax({
        type: 'POST',
        url: 'delete.php',
        data: {
          delete_selected: 1,
          ids: ids.join(',')
        },
        success: function (response) {
          var res = String(response || '').trim();
          if (res === '1') {
            ids.forEach(function (id) {
              $('#customer-row-' + id).fadeOut(250, function () {
                $(this).remove();
                checkIfTableEmpty();
              });
            });
            $('#checkboxallcustomer').prop('checked', false);
          } else {
            alert(res);
          }
        },
        error: function (xhr) {
          alert('حدث خطأ أثناء الحذف: ' + xhr.status);
        }
      });
    }
  });
</script>