<?php
 include_once "../shared/connection.php";
 include_once "../shared/customer-authguard.php";

 if(isset($_POST['submit'])){

 $pid=$_GET['pid'];
 $name=$_GET['name'];
 $price=$_GET['price'];
 $detail=$_GET['detail'];
 $imgpath=$_GET['imgpath'];
 $cname=$_GET['cname'];
 $Message=$_GET['Message'];


 $status=mysqli_query($conn,"insert into orders (pid,name,price,detail,imgpath,cname,Message) values($pid,'$name','$price','$detail','$imgpath','$cname','$Message')");

 if($status){
   header("location:index2.php");
 }
 else{
    echo"unable to add details";
    echo mysqli_error($conn);
 }
}
?>