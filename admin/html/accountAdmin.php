<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// الاتصال بقاعدة البيانات aghsan.sql في XAMPP
$host   = "127.0.0.1";
$dbUser = "root";
$dbPass = "";
$dbName = "aghsan.sql";

$conn = new mysqli($host, $dbUser, $dbPass, $dbName);
if ($conn->connect_error) {
    die("فشل الاتصال بقاعدة البيانات: " . htmlspecialchars($conn->connect_error, ENT_QUOTES, 'UTF-8'));
}
$conn->set_charset("utf8mb4");

// تحديد معرّف الحساب (من الجلسة أو الرابط، أو أول حساب admin في جدول users)
$accountId = $_SESSION['user_id'] ?? ($_SESSION['id'] ?? ($_GET['id'] ?? null));

if (empty($accountId)) {
    $resAdmin = $conn->query("SELECT id FROM users WHERE role = 'admin' ORDER BY id ASC LIMIT 1");
    if ($resAdmin && $rowAdmin = $resAdmin->fetch_assoc()) {
        $accountId = (int)$rowAdmin['id'];
    } else {
        $resFirst = $conn->query("SELECT id FROM users ORDER BY id ASC LIMIT 1");
        if ($resFirst && $rowFirst = $resFirst->fetch_assoc()) {
            $accountId = (int)$rowFirst['id'];
        }
    }
} else {
    $accountId = (int)$accountId;
}

$alertMessage = '';
$alertType = '';

// 1. معالجة حفظ التغييرات في جدول users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_changes'])) {
    $firstName    = trim($_POST['firstName'] ?? '');
    $lastName     = trim($_POST['lastName'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $businessName = trim($_POST['organization'] ?? '');
    $phoneNumber  = trim($_POST['phoneNumber'] ?? '');
    $address      = trim($_POST['address'] ?? '');
    $country      = trim($_POST['country'] ?? '');
    $currency     = trim($_POST['currency'] ?? '');

    if (!empty($accountId)) {
        $sql = "UPDATE users SET
                    first_name = ?,
                    last_name = ?,
                    email = ?,
                    business_name = ?,
                    phone = ?,
                    address = ?,
                    country = ?,
                    currency = ?
                WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param(
                "ssssssssi",
                $firstName,
                $lastName,
                $email,
                $businessName,
                $phoneNumber,
                $address,
                $country,
                $currency,
                $accountId
            );

            if ($stmt->execute()) {
                $alertType = 'success';
                $alertMessage = 'تم حفظ التغييرات بنجاح في قاعدة البيانات.';
            } else {
                $alertType = 'danger';
                $alertMessage = 'حدث خطأ أثناء حفظ التغييرات: ' . htmlspecialchars($stmt->error, ENT_QUOTES, 'UTF-8');
            }
            $stmt->close();
        } else {
            $alertType = 'danger';
            $alertMessage = 'تعذر تجهيز استعلام التحديث: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
        }
    } else {
        $alertType = 'warning';
        $alertMessage = 'لم يتم العثور على سجل مستخدم في جدول users.';
    }
}

// 2. معالجة تعطيل الحساب في جدول users
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['deactivate_account'])) {
    if (!isset($_POST['accountActivation'])) {
        $alertType = 'warning';
        $alertMessage = 'يرجى تحديد مربع «أؤكد إلغاء تنشيط حسابي» أولاً.';
    } elseif (!empty($accountId)) {
        $sqlDeactivate = "UPDATE users SET is_active = 0, is_deleted = 1 WHERE id = ?";
        $stmtDeactivate = $conn->prepare($sqlDeactivate);

        if ($stmtDeactivate) {
            $stmtDeactivate->bind_param("i", $accountId);

            if ($stmtDeactivate->execute()) {
                $alertType = 'success';
                $alertMessage = 'تم تعطيل الحساب بنجاح (is_active = 0, is_deleted = 1).';
            } else {
                $alertType = 'danger';
                $alertMessage = 'حدث خطأ أثناء تعطيل الحساب: ' . htmlspecialchars($stmtDeactivate->error, ENT_QUOTES, 'UTF-8');
            }
            $stmtDeactivate->close();
        } else {
            $alertType = 'danger';
            $alertMessage = 'تعذر تجهيز استعلام تعطيل الحساب: ' . htmlspecialchars($conn->error, ENT_QUOTES, 'UTF-8');
        }
    } else {
        $alertType = 'warning';
        $alertMessage = 'لم يتم العثور على سجل مستخدم لتعطيله.';
    }
}

// 3. جلب البيانات الحالية للمسؤول من جدول users
$userData = [
    'first_name'    => '',
    'last_name'     => '',
    'email'         => '',
    'business_name' => '',
    'phone'         => '',
    'address'       => '',
    'country'       => '',
    'currency'      => '',
    'is_active'     => 1
];

if (!empty($accountId)) {
    $stmtFetch = $conn->prepare("SELECT first_name, last_name, email, business_name, phone, address, country, currency, is_active FROM users WHERE id = ? LIMIT 1");
    if ($stmtFetch) {
        $stmtFetch->bind_param("i", $accountId);
        $stmtFetch->execute();
        $result = $stmtFetch->get_result();
        if ($row = $result->fetch_assoc()) {
            $userData = array_merge($userData, $row);
        }
        $stmtFetch->close();
    }
}

include('test.php');
?>

<div class="layout-wrapper layout-content-navbar">
  <div class="layout-container">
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
          <a class="Dashboard2" href="#">حساب المسؤول</a>
          <a class="Dashboard2" href="#">/ حسابي</a>
        </div>

        <div class="navbar-nav align-items-center">
          <div class="nav-item d-flex align-items-center">
            <i class="bx bx-search fs-4 lh-0"></i>
            <input
              type="text"
              class="form-control border-0 shadow-none"
              placeholder="البحث.."
              aria-label="البحث ..."
            />
          </div>
        </div>
      </nav>
      <!-- / Navbar -->

      <!-- Content wrapper -->
      <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
          <?php if (!empty($alertMessage)): ?>
            <div class="alert alert-<?php echo htmlspecialchars($alertType, ENT_QUOTES, 'UTF-8'); ?> alert-dismissible fade show" role="alert">
              <?php echo htmlspecialchars($alertMessage, ENT_QUOTES, 'UTF-8'); ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="إغلاق"></button>
            </div>
          <?php endif; ?>

          <?php if ((int)$userData['is_active'] === 0): ?>
            <div class="alert alert-secondary" role="alert">
              هذا الحساب معطّل حالياً في قاعدة البيانات.
            </div>
          <?php endif; ?>

          <div class="row">
            <div class="col-md-12">
              <div class="card mb-4">
                <h5 class="card-header">تفاصيل الحساب</h5>
                <!-- Account -->
                <div class="card-body">
                  <div class="d-flex align-items-start align-items-sm-center gap-4">
                    <img
                      src="../assets/img/avatars/1.png"
                      alt="user-avatar"
                      class="d-block rounded"
                      height="100"
                      width="100"
                      id="uploadedAvatar"
                    />
                    <div class="button-wrapper">
                      <label for="upload" class="btn btn-primary me-2 mb-4" tabindex="0">
                        <span class="d-none d-sm-block">تحميل صورة جديدة</span>
                        <i class="bx bx-upload d-block d-sm-none"></i>
                        <input
                          type="file"
                          id="upload"
                          class="account-file-input"
                          hidden
                          accept="image/png, image/jpeg"
                          name="avatar"
                        />
                      </label>
                      <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                        <i class="bx bx-reset d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">إعادة ضبط</span>
                      </button>
                    </div>
                  </div>
                </div>
                <hr class="my-0" />
                <div class="card-body">
                  <form id="formAccountSettings" method="POST" action="">
                    <div class="row">
                      <div class="mb-3 col-md-6">
                        <label for="firstName" class="form-label">الإسم الأول</label>
                        <input
                          class="form-control"
                          type="text"
                          id="firstName"
                          name="firstName"
                          placeholder="الإسم الأول"
                          value="<?php echo htmlspecialchars($userData['first_name'], ENT_QUOTES, 'UTF-8'); ?>"
                          autofocus
                        />
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="lastName" class="form-label">الإسم الأخير</label>
                        <input
                          class="form-control"
                          type="text"
                          name="lastName"
                          id="lastName"
                          placeholder="الإسم الأخير"
                          value="<?php echo htmlspecialchars($userData['last_name'], ENT_QUOTES, 'UTF-8'); ?>"
                        />
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="email" class="form-label">الإيميل</label>
                        <input
                          class="form-control"
                          type="email"
                          id="email"
                          name="email"
                          placeholder="john.doe@example.com"
                          value="<?php echo htmlspecialchars($userData['email'], ENT_QUOTES, 'UTF-8'); ?>"
                        />
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="organization" class="form-label">المنظمة / اسم العمل</label>
                        <input
                          type="text"
                          class="form-control"
                          id="organization"
                          name="organization"
                          placeholder="اسم المنظمة"
                          value="<?php echo htmlspecialchars($userData['business_name'], ENT_QUOTES, 'UTF-8'); ?>"
                        />
                      </div>
                      <div class="mb-3 col-md-6">
                        <label class="form-label" for="phoneNumber">رقم الهاتف</label>
                        <div class="input-group input-group-merge">
                          <input
                            type="text"
                            id="phoneNumber"
                            name="phoneNumber"
                            class="form-control"
                            placeholder="202 555 0111"
                            value="<?php echo htmlspecialchars($userData['phone'], ENT_QUOTES, 'UTF-8'); ?>"
                          />
                        </div>
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="address" class="form-label">العنوان</label>
                        <input
                          type="text"
                          class="form-control"
                          id="address"
                          name="address"
                          placeholder="العنوان"
                          value="<?php echo htmlspecialchars($userData['address'], ENT_QUOTES, 'UTF-8'); ?>"
                        />
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="zipCode" class="form-label">الرمز البريدي</label>
                        <input
                          type="text"
                          class="form-control"
                          id="zipCode"
                          name="zipCode"
                          placeholder="231465"
                          maxlength="6"
                        />
                      </div>
                      <div class="mb-3 col-md-6">
                        <label class="form-label" for="country">الدولة</label>
                        <select id="country" name="country" class="select2 form-select">
                          <option value="">اختيار الدولة</option>
                          <option value="Australia" <?php if ($userData['country'] === 'Australia') echo 'selected'; ?>>أستراليا</option>
                          <option value="Bangladesh" <?php if ($userData['country'] === 'Bangladesh') echo 'selected'; ?>>بنغلادش</option>
                          <option value="Belarus" <?php if ($userData['country'] === 'Belarus') echo 'selected'; ?>>بيلاروسيا</option>
                          <option value="Brazil" <?php if ($userData['country'] === 'Brazil') echo 'selected'; ?>>البرازيل</option>
                          <option value="Canada" <?php if ($userData['country'] === 'Canada') echo 'selected'; ?>>كندا</option>
                          <option value="China" <?php if ($userData['country'] === 'China') echo 'selected'; ?>>الصين</option>
                          <option value="France" <?php if ($userData['country'] === 'France') echo 'selected'; ?>>فرنسا</option>
                          <option value="Germany" <?php if ($userData['country'] === 'Germany') echo 'selected'; ?>>ألمانيا</option>
                          <option value="India" <?php if ($userData['country'] === 'India') echo 'selected'; ?>>الهند</option>
                          <option value="Indonesia" <?php if ($userData['country'] === 'Indonesia') echo 'selected'; ?>>أندونيسيا</option>
                          <option value="Israel" <?php if ($userData['country'] === 'Israel') echo 'selected'; ?>>فلسطين</option>
                          <option value="Italy" <?php if ($userData['country'] === 'Italy') echo 'selected'; ?>>ايطاليا</option>
                          <option value="Japan" <?php if ($userData['country'] === 'Japan') echo 'selected'; ?>>اليابان</option>
                          <option value="Korea" <?php if ($userData['country'] === 'Korea') echo 'selected'; ?>>كوريا</option>
                          <option value="Mexico" <?php if ($userData['country'] === 'Mexico') echo 'selected'; ?>>ماكسيكو</option>
                          <option value="Philippines" <?php if ($userData['country'] === 'Philippines') echo 'selected'; ?>>الفلبين</option>
                          <option value="Russia" <?php if ($userData['country'] === 'Russia') echo 'selected'; ?>>مصر</option>
                          <option value="South Africa" <?php if ($userData['country'] === 'South Africa') echo 'selected'; ?>>شمال أفريقيا</option>
                          <option value="Thailand" <?php if ($userData['country'] === 'Thailand') echo 'selected'; ?>>تايلاند</option>
                          <option value="Turkey" <?php if ($userData['country'] === 'Turkey') echo 'selected'; ?>>تركيا</option>
                          <option value="Ukraine" <?php if ($userData['country'] === 'Ukraine') echo 'selected'; ?>>الأردن</option>
                          <option value="United Arab Emirates" <?php if ($userData['country'] === 'United Arab Emirates') echo 'selected'; ?>>سوريا</option>
                          <option value="United Kingdom" <?php if ($userData['country'] === 'United Kingdom') echo 'selected'; ?>>لبنان</option>
                          <option value="United States" <?php if ($userData['country'] === 'United States') echo 'selected'; ?>>العراق</option>
                        </select>
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="language" class="form-label">اللغة</label>
                        <select id="language" name="language" class="select2 form-select">
                          <option value="">اختيار اللغة</option>
                          <option value="en">اللغة الإنجليزية</option>
                          <option value="fr">اللغة العربية</option>
                        </select>
                      </div>
                      <div class="mb-3 col-md-6">
                        <label for="currency" class="form-label">العملة</label>
                        <select id="currency" name="currency" class="select2 form-select">
                          <option value="">اختيار العملة</option>
                          <option value="USD" <?php if ($userData['currency'] === 'USD') echo 'selected'; ?>>دولار أمريكي</option>
                          <option value="EUR" <?php if ($userData['currency'] === 'EUR') echo 'selected'; ?>>اليورو</option>
                          <option value="GBP" <?php if ($userData['currency'] === 'GBP') echo 'selected'; ?>>جنيه</option>
                          <option value="ILS" <?php if ($userData['currency'] === 'ILS') echo 'selected'; ?>>شيكل</option>
                        </select>
                      </div>
                    </div>
                    <div class="mt-2">
                      <button type="submit" name="save_changes" class="btn btn-primary me-2">حفظ التغيير</button>
                    </div>
                  </form>
                </div>
                <!-- /Account -->
              </div>

              <div class="card">
                <h5 class="card-header">حذف الحساب</h5>
                <div class="card-body">
                  <div class="mb-3 col-12 mb-0">
                    <div class="alert alert-warning">
                      <h6 class="alert-heading fw-bold mb-1">هل أنت متأكد أنك تريد حذف حسابك؟</h6>
                      <p class="mb-0">بمجرد حذف حسابك ، لن يكون هناك رجوع. من فضلك كن متأكدا.</p>
                    </div>
                  </div>
                  <form id="formAccountDeactivation" method="POST" action="">
                    <div class="form-check mb-3">
                      <input
                        class="form-check-input"
                        type="checkbox"
                        name="accountActivation"
                        id="accountActivation"
                      />
                      <label class="form-check-label" for="accountActivation">
                        أؤكد إلغاء تنشيط حسابي
                      </label>
                    </div>
                    <button type="submit" name="deactivate_account" class="btn btn-danger deactivate-account">تعطيل الحساب</button>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- / Content -->

        <div class="content-backdrop fade"></div>
      </div>
      <!-- Content wrapper -->
    </div>
    <!-- / Layout page -->
  </div>

  <!-- Overlay -->
  <div class="layout-overlay layout-menu-toggle"></div>
</div>
<!-- / Layout wrapper -->

<style>
  .card-body {
    margin-top: 22px;
  }

  label.form-label {
    font-family: system-ui;
    font-size: inherit;
  }

  .mt-2,
  .form-select,
  .button-wrapper,
  span.d-none.d-sm-block,
  p.mb-0,
  .alert.alert-warning,
  label.form-check-label,
  button.btn.btn-danger.deactivate-account {
    font-family: system-ui;
  }
</style>
<script>
const fileInput = document.getElementById('upload');
const avatarImg = document.getElementById('uploadedAvatar');
const resetBtn = document.querySelector('.account-image-reset');

if (fileInput && avatarImg) {
  const initialSrc = avatarImg.getAttribute('src');
  let previewUrl = null;

  fileInput.addEventListener('change', () => {
    if (!fileInput.files || !fileInput.files[0]) return;
    if (previewUrl) URL.revokeObjectURL(previewUrl);
    previewUrl = URL.createObjectURL(fileInput.files[0]);
    avatarImg.src = previewUrl;
  });

  if (resetBtn) {
    resetBtn.addEventListener('click', () => {
      fileInput.value = '';
      if (previewUrl) {
        URL.revokeObjectURL(previewUrl);
        previewUrl = null;
      }
      avatarImg.src = initialSrc;
    });
  }
}
</script>
</body>