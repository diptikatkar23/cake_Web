<?php
$cartid=$_GET['cartid'];
include_once "../shared/connection.php";
$status=mysqli_query($conn,"delete from cart where cartid=$cartid");
if($status)
{
    echo"items remove from cart";
    header ("location:viewcart.php");
}
else{
    echo"error in removing";
    echo mysqli_error($conn);
}
?>