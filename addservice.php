<?php  
   session_start();
   $con = mysqli_connect('localhost', 'root','', 'aghsan.sql');
if (isset($_REQUEST['nameservice'])) {
   // removes backslashes
   
   //escapes special characters in a string


   $nameservice= stripslashes($_REQUEST['nameservice']);
   $nameservice = mysqli_real_escape_string($con, $nameservice);

   $description = stripslashes($_REQUEST['description']);
   $description = mysqli_real_escape_string($con, $description);

   $video = $_FILES["video"]["name"];
  

   // المسار المؤقت للملف
   $video_tmp_name = $_FILES["video"]["tmp_name"];
   
   // المسار الذي يتم حفظ الملف فيه في السيرفر
   $video_path = "upload/" . $video;
   
   // تحميل الملف إلى المسار المؤقت
   move_uploaded_file($video_tmp_name, $video_path);
   
 


   $photo = $_FILES["photo"]["name"];
  

   // المسار المؤقت للملف
   $photo_tmp_name = $_FILES["photo"]["tmp_name"];
   
   // المسار الذي يتم حفظ الملف فيه في السيرفر
   $photo_path = "uploadphoto/" . $photo;
   
   // تحميل الملف إلى المسار المؤقت
   move_uploaded_file($photo_tmp_name, $photo_path);
   
   

   $attached = $_FILES["attached"]["name"];
  

   // المسار المؤقت للملف
   $attached_tmp_name = $_FILES["attached"]["tmp_name"];
   
   // المسار الذي يتم حفظ الملف فيه في السيرفر
   $attached_path = "uploadattached/" . $attached;
   
   // تحميل الملف إلى المسار المؤقت
   move_uploaded_file($attached_tmp_name, $attached_path);

   $price = stripslashes($_REQUEST['price']);
   $price = mysqli_real_escape_string($con, $price);


   $time = stripslashes($_REQUEST['time']);
   $time = mysqli_real_escape_string($con, $time);



$admin_id = isset($_SESSION['admin_id']) ? (int)$_SESSION['admin_id'] : 1;
$category = isset($_REQUEST['category']) && $_REQUEST['category'] !== ''
    ? mysqli_real_escape_string($con, $_REQUEST['category'])
    : 'general';
$price = (float)$price;
$time = (int)$time;

$query = "INSERT INTO `services` (
            `admin_id`, `title`, `category`, `description`,
            `standard_price`, `duration_minutes`,
            `image_url`, `video_url`, `attachment_url`
          ) VALUES (
            '$admin_id', '$nameservice', '$category', '$description',
            '$price', '$time',
            '$photo_path', '$video_path', '$attached_path'
          )";

$result = mysqli_query($con, $query);

if ($result) {
    header("Location: add.php");
    exit;
} else {
    echo "خطأ في حفظ الخدمة: " . mysqli_error($con);
}
}

?>


