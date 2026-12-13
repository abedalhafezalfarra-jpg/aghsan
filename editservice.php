<?php include('test.php'); ?>

<?php
$customer_id = $_GET['id']; // from the url
$con = mysqli_connect('localhost', 'root','', 'aghsan.sql');
$sql = "SELECT * FROM newservice where id=".$customer_id;

$result = mysqli_query($con, $sql);
$customer = mysqli_fetch_array($result);


 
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
      
                      <a class="Dashboard2" href="index.html">الصفحة الرئيسية</a>
                      <a class="Dashboard2" href="#">/ تعديل التفاصيل</a>
        
                    </div>
               
      
                  </div>
                </nav>

                    <!-- Modal content -->
                    <div class="modal-content edit">
                      <div class="modal-header">
                        <p class="newcustomer edit">  تعديل التفاصيل</p>
                        
                      </div>



                <form   method="POST"  id="form_service" enctype="multipart/form-data" 
  >
                      <div class="marjin">
                          <div class="container">
                        
                              <div class="row mt-5">
                                  <div class="col-md-6">
  
                                      <label class="label-form m-b-sm " style="font-size: 30px;color:#5cb85c">عنوان الخدمة
                                      <span style="color:#ff0000">*</span></label>
                                      <br>
                                       <input type="text" name="nameservice" id="nameservice" class="form-control classToValidate"value="<?=$customer['nameservice']?>">
                                       </div>
                                       </div>
  
                                      <label class="label-form m-b-sm mt-2 " id="info"
                                          style="font-size: 30px;color:#5cb85c">معلومات عن الخدمة</label>
                                          <br><br>
                                       <input name="description"  id="description" class="form-control classToValidate" value="<?=$customer['description']?>"/> 
                           
  
  
                              <br>
  
                              <div class="container">
                                  <div class="col-md-12">
                                      <span class="col-md-4" style="padding-left:0px !important;">
                                          <label class="label-form padding5 " style="font-size: 20px ;color:#5cb85c"
                                              id="videoz">فيديوهات
                                              الخدمة
                                              <input type="file" class="btn btn-primary btn-service-white m-2"
                                                  style="margin-top: -10px;" id="video" name="video" >
                                                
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
                                                  style="margin-top: -10px;" id="photo" name="photo" >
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
                              <input id="price" name="price" class="form-control classToValidate"value="<?=$customer['price']?>"/>
                              <div class="form-group service_duration">
                                  <label style="color:#5cb85c">مدة الخدمة</label>
                                  <br>
                                  <div class="row">
                                      <div class="col-md-6">
                                          <select class="form-control service_time_unit" name="time" id="time"value="<?=$customer['time']?>">
                                              <option value="15 Min">15 دقيقة</option>
                                              <option value="30 Min">30 دقيقة</option>
                                              <option value="hour">ساعة</option>
                                              <option value="day">يومياً</option>
                                              <option value="week">أسبوعياُ</option>
                                              <option value="fortnight">كل أسبوعين</option>
                                              <option value="month">شهرياً</option>
                                          </select>
                                      </div>
                                  </div>
                                  <input type="submit" class="btn success" name ="saveservice" id="saveservice"></input>
                                  
                              </div>
                          </div>
                      </div>
                      </form>
</div>
</div>
</div>
</div>

<script >
        $(document).ready(function() {
        
        $('#saveservice').on('click',function(){
          // check for required fields
          var nameservice =$('#nameservice').val();
    
          // get the form's data
          var data = $('#form_service').serialize();
         
          // check if any required input is empty
        
          if(nameservice=='' ){
          alert('الرجاء تعبئة كافة الحقول المطلوبة!');
        }
              else{
               
                $.ajax({
                  type:'POST',
                  data: data,
                  url:"editservice2.php",
                  
                  success:function(data){ 
                  
                    alert(""+data);


                  }
                });
              }
  
            })
            
     
         
  
  
          });
  
  
        
  
     
      </script>
