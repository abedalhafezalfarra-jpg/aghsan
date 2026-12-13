<?php include('test.php'); ?>
<?php
 $con = mysqli_connect('localhost', 'root','', 'aghsan.sql');
 $customer_id = $_GET['id'];
 $sql = "SELECT * FROM newbooking WHERE id=".$customer_id  ;
 $re=mysqli_query($con, $sql);
 while($row = mysqli_fetch_array($re)) {?>
<table class="table" id="table">
                    
                    <thead>
    <tr>
        <th class="tableaddress">الزبون</th>
        <th class="tableaddress">العنوان</th>
        <th class="tableaddress" >الخدمة</th>
        <th class="tableaddress">تاريخ الحجز</th>
      <th class="tableaddress">  العامل</th> 
      <th class="tableaddress">  الملاحظات</th>
      </tr>
                        <td><?=$row["customer"]?></td>
                        <td><?=$row["locations"]?></td>
                        <td><?=$row["services"]?></td>
                        <td><?=$row["dates"]?></td>
                        <td><?=$row["feildworker"]?></td>
                        <td><?=$row["notes"]?></td>
                      
                      
 </table>
 </thead>
 
                      <?php }
?>

