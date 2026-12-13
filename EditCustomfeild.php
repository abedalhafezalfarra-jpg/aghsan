<?php include('test.php'); ?>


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

            <a class="Dashboard2" href="index.html">الصفحة الرئيسية</a>
            <a class="Dashboard2" href="#">/  الإعدادات </a>
            <a class="Dashboard2" href="#">/ إضافة حقل جديد</a> 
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

    
        <div class=" newCustomFeild">
              <p class="addFeild">
                        إضافة حقل جديد
              </p>
           <form method="POST"  id="savecustomer_form2" enctype="multipart/form-data"  >
              <div class="tit">
                <p class="cntct feild1"> اسم المجال</p>
              <input type="text"  name="fnames" id="feildnames" class="namee feild" placeholder="اسم المجال"/> 
          

         
            <p class="cntct feild2"> نص توضيحي </p>
          <input type="text"  name="fnames" id="feildnames2" class="namee feild2" /> 


          <p class="cntct feild2"> نوع المجال  </p>
          <div class="mb-3">
            <select id="defaultSelect" class="form-select">
              <option>إفتراضي  </option>
              <option value="1">نص</option>
              <option value="2">قائمة منسدلة</option>
              <option value="3">توقيع</option>
            </select>
          </div>



          <div class="save save2">
            <button type="submit" class="btn success" id="save" name="save">حفظ</button>
            </div>
            <br> <br> 
            </div>
            </div></div>
            <br> <br> <br>
            </div></div>
            <br>
           </div>

  <style>
   
    .addFeild{
      font-size:30px;
      color: #000000bd;
      font-weight: bold;
      margin-right: 40px;
      margin-top:50px;
    }
    p.cntct.feild1 {
      color: #000000bd;
      font-size:23px;
      font-weight: bold;
  
    }
    input#feildnames {
    width: 497px;


    border-radius: 9px;
    margin-right: 30px;
    margin-top: 3px;
    height: 300x;
    height: 55px !important;
}
.tit {
    margin-right: 94px;
    margin-top: 40px;
}
p.cntct.feild2 {
      color: #000000bd;
      font-size:23px;
      font-weight: bold;
      margin-top:35px;
  
    }
    input#feildnames2 {
    width:500px;
    border-radius: 9px;
    margin-right: 30px;
    margin-top: 3px;
    height:300px !important;
}
.form-select {
    width: 53% !important;
    margin-right: 31px;
}

    </style>