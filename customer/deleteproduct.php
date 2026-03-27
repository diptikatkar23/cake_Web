<?php
 $pid=$_GET['pid'];
 //echo"Recived id=$pid";
 include_once "../shared/connection.php";
   $status=mysqli_query($conn,"delete from product where pid=$pid");
   if($status){
    echo"product deleted successfully..";
    header("location:view.php");
   }
  else{
    echo"delete failed..";
    echo mysqli_error($conn);
  }
?>