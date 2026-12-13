<?php include('test.php'); ?>
<head>
<title> حقل خاص</title>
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
              <a class="Dashboard2" href="#">/  الحجوزات </a>
              <a class="Dashboard2" href="#">/  كل الحجوزات</a>


            </div>

            <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <i class="bx bx-search fs-4 lh-0"></i>
                  <input
                    id="searchbooking"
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
                    
             
                 
                  <a href="javascript:;" name="Delete"  class="btn btn-outline btn-primary deleteAll" id="Delete"><i class="bx bx-trash me-2"></i>حذف الجميع</a>
              
              
                  <a href="javascript:;" class="btn btn-outline btn-primary delete_selected">حذف المحدد</a>
                  </a>

                  <!-- Modal -->
                  <div class="modal fade" id="modalCenter" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" role="document">
                      <div class="modal-content">
                        <div class="modal-header">
                          <h5 class="modal-title" id="modalCenterTitle">Modal title</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                          <div class="row">
                            <div class="col mb-3">
                              <label for="nameWithTitle" class="form-label">Name</label>
                              <input type="text" id="nameWithTitle" class="form-control" placeholder="Enter Name">
                            </div>
                          </div>
                          <div class="row g-2">
                            <div class="col mb-0">
                              <label for="emailWithTitle" class="form-label">Email</label>
                              <input type="text" id="emailWithTitle" class="form-control" placeholder="xxxx@xxx.xx">
                            </div>
                            <div class="col mb-0">
                              <label for="dobWithTitle" class="form-label">DOB</label>
                              <input type="text" id="dobWithTitle" class="form-control" placeholder="DD / MM / YY">
                            </div>
                          </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                            Close
                          </button>
                          <button type="button" class="btn btn-primary">Save changes</button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- Basic Bootstrap Table -->
              <div class="card">
              
                <div class="table-responsive text-nowrap">
                <table class="table" id="table">
                    
                <thead>
                      <tr>
                       
                        <th class="tableaddress" >الخدمة</th>
                        
                        <th class="tableaddress">الزبون</th>
                        <th class="tableaddress">وقت الحجز</th>
                        <th><input type="checkbox" name="checkboxall" id="checkboxallcustomer" class="check_all_btn"></th>  
                      </tr>
                    </thead>
                      <tbody>
                      <?php
                       $con = mysqli_connect('localhost', 'root', '', 'aghsan.sql');
$sql = "SELECT * FROM bookings";
$result = mysqli_query($con, $sql);
while ($row = mysqli_fetch_array($result)) {
?>
  <tr>
    <td><a href="detail.php?id=<?= $row['id'] ?>"><?= $row["service_id"] ?></a></td>
    <td><?= $row["customer_first_name"] . " " . $row["customer_last_name"] ?></td>
    <td><?= ($row["booking_city"] ?? '') . " - " . ($row["booking_address"] ?? '') ?></td>
                      <td><input type="checkbox" name="checkbox" value="<?php echo $row['id']; ?>" id="checkboxcustomer" class="check_all_btn"></td>
                      <td>
                        <div class="dropdown">
                              <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bx bx-dots-vertical-rounded"></i>
                              </button>
                              <div class="dropdown-menu" style="">
                                <a class="dropdown-item" id="myBtn1" href="editbooking.php?id=<?=$row['id']?>"><i class="bx bx-edit-alt me-2"></i> تعديل</a>
                                <a class="dropdown-item delete_selected" id="<?=$row['id']?>" href="javascript:void(0);"><i class="bx bx-trash me-2"></i> حذف</a>
                              </div>
                            </div>
  
  
                       </td>  
                    </tr>
                       <?php
                      }
                    ?>
                
               
                    </tbody>
                    <script>
                      $('#Delete').on('click',function(){
                        if(confirm('هل أنت متأكد من حذف جميع البيانات')){
                          $.ajax({
                            type:'post',
                            data:'delete_all=1',
                            url:'deletebooking.php',
                            success:function(){
                              $('#table tbody tr').css('background','#f0f0f0');
                              $('#table tbody').append('<tr><td colspan="2">لا يوجد تفاصيل </td></tr>')
                              $('#table tbody tr') .hide("slow");
                            }
                          });
                          
                        }

                      });
                                          $('#checkboxallcustomer').click(function(event) {   
                                            if(this.checked) {
                                                // Iterate each checkbox
                                                $(':checkbox').each(function() {
                                                    this.checked = true;                        
                                                });
                                            } else {
                                                $(':checkbox').each(function() {
                                                    this.checked = false;                       
                                                });
                                            }
                                        }); 
                    
                    
                    </script>
  <script>         
                    // استدعاء الجدول والcheckbox
  $('.delete_selected').on('click',function(){
  // Get all checkboxes that are checked
  var checkboxes = document.querySelectorAll('input[name="checkbox"]:checked');
  // Get the IDs of the selected rows
  var ids = [];
  var selected_id = $(this).attr('id');
  if(selected_id && typeof(selected_id)!='undefined'){
    ids.push(selected_id);
  }
  else{
  for (var i = 0; i < checkboxes.length; i++) {
    ids.push(checkboxes[i].value);
  }
}

  if(confirm('هل أنت متأكد من حذف التفاصيل المحددة؟')){
                          $.ajax({
                            type:'post',
                            data:'delete_selected=1' + '&ids=' + ids,
                            url:'deletebooking.php',
                            success:function(data){
                              $('#table tbody tr').css('background','#f0f0f0');
                              $('#table tbody tr') .hide("slow");
                            }
                          });
                          
                        }

        });
        </script>
        
                    <script>
       $(document).ready(function() {
       $("#checkboxallcustomer").change(function() {
        if (this.checked) {
            $(".check").each(function() {
                this.checked=true;
            });
        } else {
            $(".check").each(function() {
                this.checked=false;
            });
        }
    });

    $(".check").click(function () {
        if ($(this).is(":checked")) {
            var isAllChecked = 0;

            $(".check").each(function() {
                if (!this.checked)
                    isAllChecked = 1;
            });

            if (isAllChecked == 0) {
                $("#checkboxallcustomer").prop("checked", true);
            }     
        }
        else {
            $("#checkboxallcustomer").prop("checked", false);
        }
    });
});



                    </script>
                                               <script>
        $('#searchbooking').on('blur',function(){
          var keyword = $(this).val();
          $.ajax({
            type:'post',
            data:'keyword='+ keyword,
            url:'searchbooking.php',
            success:function(html){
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

      input#checkbox,input#checkboxallcustomer {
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
              th.tableaddress ,th.adress2  {
                  font-family: system-ui !important;
                  font-size: 16px;
                  font-weight: bolder !important;
              }

</style>

