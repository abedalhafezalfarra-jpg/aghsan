<?php include('test.php'); ?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
    <div class="layout-page">
      <nav
        class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar"
      >
        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
          <a class="Dashboard2" href="#">/ الموظفين</a> <br>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
          <input
            id="search_feildworker"
            type="text"
            class="form-control border-0 shadow-none"
            placeholder="البحث عن الموظفين..."
            aria-label="البحث عن الموظفين..."
          />
        </div>
      </nav>

      <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
          <div class="row">
            <div class="col-md-12">
              <ul class="nav nav-pills flex-column flex-md-row mb-3"></ul>
              <div class="card mb-4">
                <form method="POST" action="javascript:void(0);" onsubmit="return false;">
                  <div class="container-xxl flex-grow-1 container-p-y">
                    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">كل الموظفين</span></h4>

                    <a href="javascript:;" name="Delete" class="btn btn-outline btn-primary deleteAll" id="Delete">
                      <i class="bx bx-trash me-2"></i>حذف الجميع
                    </a>

                    <a href="javascript:;" class="btn btn-outline btn-primary" id="btn_delete_selected_top">
                      حذف المحدد
                    </a>
                    <a href="add_fieldworker_page.php" class="btn btn-primary me-2">+ إضافة موظف</a>

                    <br><br>
                    <div class="card">
                      <div class="table-responsive text-nowrap" style="min-height:400px">
                        <table class="table" id="table">
                          <thead>
                            <tr>
                              <th class="tablename">الإسم</th>
                              <th class="tableaddress">الايميل</th>
                              <th class="tableaddress">العنوان</th>
                              <th><input type="checkbox" name="checkboxall" id="checkboxallcustomer" class="check_all_btn"></th>
                              <th></th>
                            </tr>
                          </thead>
                          <tbody>
                            <?php
                            if ($_SERVER['SERVER_NAME'] === 'localhost' || $_SERVER['SERVER_NAME'] === '127.0.0.1') { $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql'); } else { $con = mysqli_connect('sql209.infinityfree.com', 'if0_43604047', 'Abed8085724', 'if0_43604047_aghsan'); }
                            if (!$con) {
                                die('فشل الاتصال بقاعدة البيانات: ' . mysqli_connect_error());
                            }
                            mysqli_set_charset($con, 'utf8mb4');

                            $sql = "SELECT * FROM `users` WHERE `role` = 'fieldworker'";
                            $result = mysqli_query($con, $sql);
                            while ($row = mysqli_fetch_assoc($result)) {
                                $wid = (int)($row['id'] ?? 0);
                            ?>
                              <tr data-row-id="<?= $wid ?>">
                                <td><a href="detailfieldworker.php?id=<?= $wid ?>"><?= htmlspecialchars((string)($row['first_name'] ?? '') . ' ' . (string)($row['last_name'] ?? ''), ENT_QUOTES, 'UTF-8') ?></a></td>
                                <td><?= htmlspecialchars((string)($row['email'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars((string)($row['address'] ?? ''), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><input type="checkbox" name="checkbox[]" value="<?= $wid ?>" class="row-checkbox"></td>
                                <td>
                                  <div class="dropdown">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                      <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu">
                                      <a class="dropdown-item" href="editfeildworker.php?id=<?= $wid ?>">
                                        <i class="bx bx-edit-alt me-2"></i> تعديل
                                      </a>
                                      <a class="dropdown-item delete-single-worker" data-id="<?= $wid ?>" href="javascript:void(0);">
                                        <i class="bx bx-trash me-2"></i> حذف
                                      </a>
                                    </div>
                                  </div>
                                </td>
                              </tr>
                            <?php
                            }
                            ?>
                          </tbody>
                        </table>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="layout-overlay layout-menu-toggle"></div>
</div>

<script>
  $(document).ready(function () {
    $('#checkboxallcustomer').on('click', function () {
      $('.row-checkbox').prop('checked', this.checked);
    });

    function deleteWorkers(ids, isAll) {
      var payload = isAll
        ? { delete_all: 1 }
        : { delete_selected: 1, ids: ids.join(',') };

      $.ajax({
        type: 'POST',
        url: 'deletefieldworker.php',
        data: payload,
        success: function (response) {
          var res = String(response || '').trim();
          if (res === '1' || res === '' || res.toLowerCase().includes('success')) {
            if (isAll) {
              $('#table tbody').html('<tr><td colspan="5">لا يوجد موظفين</td></tr>');
            } else {
              ids.forEach(function (id) {
                $('#table tbody tr[data-row-id="' + id + '"]').fadeOut(250, function () {
                  $(this).remove();
                });
              });
            }
          } else {
            alert(res);
          }
        },
        error: function (xhr) {
          alert('حدث خطأ أثناء الحذف: ' + xhr.status);
        }
      });
    }

    $(document).on('click', '.delete-single-worker', function (e) {
      e.preventDefault();
      var workerId = $(this).data('id');
      if (!workerId) return;
      if (confirm('هل أنت متأكد من حذف هذا الموظف؟')) {
        deleteWorkers([String(workerId)], false);
      }
    });

    $('#btn_delete_selected_top').on('click', function (e) {
      e.preventDefault();
      var ids = [];
      $('.row-checkbox:checked').each(function () {
        ids.push(String($(this).val()));
      });
      if (ids.length === 0) {
        alert('الرجاء تحديد موظف واحد على الأقل أولاً.');
        return;
      }
      if (confirm('هل أنت متأكد من حذف الموظفين المحددة؟')) {
        deleteWorkers(ids, false);
      }
    });

    $('#Delete').on('click', function (e) {
      e.preventDefault();
      if (confirm('هل أنت متأكد من حذف جميع الموظفين؟')) {
        deleteWorkers([], true);
      }
    });

    $('#search_feildworker').on('blur', function () {
      var keyword = $(this).val();
      $.ajax({
        type: 'POST',
        url: 'searchfeildworker.php',
        data: { keyword: keyword },
        success: function (html) {
          $('#table tbody').html(html);
        }
      });
    });
  });
</script>