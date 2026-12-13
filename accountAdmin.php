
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

              <a class="Dashboard2" href="#"> حساب المسؤول</a>
              <a class="Dashboard2" href="#">/  حسابي </a>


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

            <div class="container-xxl flex-grow-1 container-p-y">
             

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
                            <span class="d-none d-sm-block" >تحميل صورة جديدة</span>
                            <i class="bx bx-upload d-block d-sm-none"></i>
                            <input
                              type="file"
                              id="upload"
                              class="account-file-input"
                              hidden
                              accept="image/png, image/jpeg"
                            />
                          </label>
                          <button type="button" class="btn btn-outline-secondary account-image-reset mb-4">
                            <i class="bx bx-reset d-block d-sm-none"></i>
                            <span class="d-none d-sm-block">إعادة ضبط  </span>
                          </button>

                        </div>
                      </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                      <form id="formAccountSettings" method="POST" onsubmit="return false">
                        <div class="row">
                          <div class="mb-3 col-md-6">
                            <label for="firstName" class="form-label">الإسم الأول</label>
                            <input
                              class="form-control"
                              type="text"
                              id="firstName"
                              name="firstName"
                              placeholder="الإسم الأول"
                              autofocus
                            />
                          </div>
                          <div class="mb-3 col-md-6">
                            <label for="lastName" class="form-label">الإسم الأخير</label>
                            <input class="form-control" type="text" name="lastName" id="lastName" placeholder="الإسم الأخير" />
                          </div>
                          <div class="mb-3 col-md-6">
                            <label for="email" class="form-label">الإيميل</label>
                            <input
                              class="form-control"
                              type="text"
                              id="email"
                              name="email"
                              placeholder="john.doe@example.com"
                            />
                          </div>
                          <div class="mb-3 col-md-6">
                            <label for="organization" class="form-label">المنظمة</label>
                            <input
                              type="text"
                              class="form-control"
                              id="organization"
                              name="organization"
                              placeholder="اسم المنظمة"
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
                              />
                            </div>
                          </div>
                          <div class="mb-3 col-md-6">
                            <label for="address" class="form-label">العنوان</label>
                            <input type="text" class="form-control" id="address" name="address" placeholder="العنوان" />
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
                            <label class="form-label" for="country">الدولة </label>
                            <select id="country" class="select2 form-select">
                              <option value="">اختيار الدولة</option>
                              <option value="Australia">أستراليا</option>
                              <option value="Bangladesh">بنغلادش</option>
                              <option value="Belarus">بيلاروسيا</option>
                              <option value="Brazil">البرازيل</option>
                              <option value="Canada">كندا</option>
                              <option value="China">الصين</option>
                              <option value="France">فرنسا</option>
                              <option value="Germany">ألمانيا</option>
                              <option value="India">الهند</option>
                              <option value="Indonesia">أندونيسيا</option>
                              <option value="Israel">فلسطين</option>
                              <option value="Italy">ايطاليا</option>
                              <option value="Japan">اليابان</option>
                              <option value="Korea">كوريا</option>
                              <option value="Mexico">ماكسيكو</option>
                              <option value="Philippines">الفلبين</option>
                              <option value="Russia">مصر</option>
                              <option value="South Africa">شمال أفريقيا </option>
                              <option value="Thailand">تايلاند</option>
                              <option value="Turkey">تركيا</option>
                              <option value="Ukraine">الأردن</option>
                              <option value="United Arab Emirates">سوريا</option>
                              <option value="United Kingdom">لبنان</option>
                              <option value="United States"> العراق</option>
                            </select>
                          </div>
                          <div class="mb-3 col-md-6">
                            <label for="language" class="form-label">اللغة</label>
                            <select id="language" class="select2 form-select">
                              <option value="">اختيار اللغة </option>
                              <option value="en">اللغة الإنجليزية </option>
                              <option value="fr">اللغة العربية</option>
                             
                            </select>
                          </div>
                         
                          <div class="mb-3 col-md-6">
                            <label for="currency" class="form-label">العملة</label>
                            <select id="currency" class="select2 form-select">
                              <option value="">اختيار العملة </option>
                              <option value="usd">دولار أمريكي</option>
                              <option value="euro">اليورو</option>
                              <option value="pound">جنيه</option>
                              <option value="bitcoin">شيكل</option>
                            </select>
                          </div>
                        </div>
                        <div class="mt-2">
                          <button type="submit" class="btn btn-primary me-2">حفظ التغيير</button>
                          <!-- <button type="reset" class="btn btn-outline-secondary">إالغاء</button> -->
                        </div>
                      </form>
                    </div>
                    <!-- /Account -->
                  </div>
                  <div class="card">
                    <h5 class="card-header">حذف الحساب </h5>
                    <div class="card-body">
                      <div class="mb-3 col-12 mb-0">
                        <div class="alert alert-warning">
                          <h6 class="alert-heading fw-bold mb-1">هل أنت متأكد أنك تريد حذف حسابك؟</h6>
                          <p class="mb-0">بمجرد حذف حسابك ، لن يكون هناك رجوع. من فضلك كن متأكدا.</p>
                        </div>
                      </div>
                      <form id="formAccountDeactivation" onsubmit="return false">
                        <div class="form-check mb-3">
                          <input
                            class="form-check-input"
                            type="checkbox"
                            name="accountActivation"
                            id="accountActivation"
                          />
                          <label class="form-check-label" for="accountActivation"
                            >أؤكد إلغاء تنشيط حسابي</label
                          >
                        </div>
                        <button type="submit" class="btn btn-danger deactivate-account">تعطيل الحساب</button>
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

.mt-2 ,.form-select ,.button-wrapper ,span.d-none.d-sm-block ,p.mb-0 ,.alert.alert-warning,label.form-check-label ,button.btn.btn-danger.deactivate-account {
    font-family: system-ui;
}

  </style>