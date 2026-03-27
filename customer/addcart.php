<?php

include_once "../shared/customer-authguard.php";

$userid=$_SESSION['userid'];
$pid=$_GET['pid'];


include "../shared/connection.php";

$status=mysqli_query($conn,"insert into cart(userid,pid)values($userid,$pid)");

if($status)
{
 echo "product added to cart successfully";
 header ("location:viewcart.php");
}
else{
    echo "unable to add product";
    echo mysqli_error($conn);
}
?>