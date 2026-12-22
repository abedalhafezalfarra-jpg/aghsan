<?php  
   session_start();
   $con = mysqli_connect('127.0.0.1', 'root', '', 'aghsan.sql');
if (isset($_REQUEST['namee'])) {
   // removes backslashes
   
   //escapes special characters in a string


   $namee= stripslashes($_REQUEST['namee']);
   $namee = mysqli_real_escape_string($con, $namee);

   $descriptions = stripslashes($_REQUEST['descriptions']);
   $descriptions = mysqli_real_escape_string($con, $descriptions);

  



   $query = "INSERT into `customfeild` (namee, descriptions)
                     VALUES ('$namee' , '$descriptions')";

$result = mysqli_query($con, $query);
echo 1;


}

?>


