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

            <a class="Dashboard2" href="index.php">الصفحة الرئيسية</a>
            <a class="Dashboard2" href="#">/  الإعدادات </a>
            <a class="Dashboard2" href="#">/ إضافة حقل جديد</a> 
          </div>

          <div class="navbar-nav align-items-center">
              <div class="nav-item d-flex align-items-center">
                <i class="bx bx-search fs-4 lh-0"></i>
                <input id="searchcustomfeild"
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
              <input type="text"  name="namee" id="namee" class="namee feild" placeholder="اسم المجال"/> 
          

         
            <p class="cntct feild2"> نص توضيحي </p>
          <input type="text"  name="descriptions" id="descriptions" class="namee feild2" /> 


 

      
          <div class="save save2">
            <button type="submit" class="btn success"  name="savecustom" id="savecustom">حفظ</button>
            </div>
            <br> <br> 
            </div>
</form>
            </div></div>
        
            <br>
           </div>


           <script > $(document).ready(function() {
            
            $('#savecustom').on('click',function(){
              // check for required fields
              var name =$('#namee').val();
              var description =$('#descriptions').val();
          
             
              var data = $('#savecustomer_form2').serialize();
        // اذا باقي الانبوت التعليم وهدول مهمين مفروض نعرفهم هنا ك متغيرات ونحطهم بجملة ال اف 
              // get the form's data
            //  var data = $('#register_form').serialize();
              // check if any required input is empty
              if(name=='' || description==''  ){
                alert('الرجاء تعبئة كافة الحقول المطلوبة!');
              }
              else{
                // check for the password and confirm password
                $.ajax({
                        type:'POST',
                        data: data,
                        url:"addcustomfeild.php",
                        success:function(data){ 
                         
                          console.log(data);
                        
                          if(data == 1){
                          
                           alert("تم حفظ البيانات بنجاح");
        
                          }
                          else{
                            alert("لم يتم حفظ البيانات ");
                          }
                          
        
                        }
        
                      });
            
                }
            });
            });
        </script>
          <script>
        $('#searchcustomfeild').on('blur',function(){
          var keyword = $(this).val();
          $.ajax({
            type:'post',
            data:'keyword='+ keyword,
            url:'searchcustomfeild.php',
            success:function(html){
              $('#table tbody').html(html);

            }

          });

        });



      
</script>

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