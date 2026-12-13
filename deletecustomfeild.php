<?php
// توصيل قاعدة البيانات
$con = mysqli_connect('localhost', 'root','', 'aghsan.sql');
$id=$_POST['ids'];
// separate the ids depending on the comma ','
$ids_array = explode(',',$id);

// التحقق من وصول الطلب POST
if(isset($_POST['delete_all'])) {
    $sql = "DELETE FROM `customfeild`";
    $result = mysqli_query($con, $sql);

    // الرد على الطلب AJAX بنجاح / خطأ
    if ($result) {
        echo "تم حذف البيانات بنجاح";
    } else {
        echo "خطأ في حذف البيانات: " . mysqli_error($con);
    }
  }
  if(isset($_POST['delete_selected'])) {
    
    foreach($ids_array as $id){
    $sql = "DELETE FROM customfeild WHERE id=$id";
    $result = mysqli_query($con, $sql);
    }
    
  }
?>
