<?php
 include_once "../shared/customer-authguard.php";
 include "../shared/connection.php";
 
 $userid= $_SESSION['userid'];
$result=mysqli_query($conn,"select * from cart join product on cart.pid=product.pid where userid=$userid");

while($row=mysqli_fetch_assoc($result))
{
                 $cartid= $row['cartid'];
                 $pid= $row['pid'];
                 $name= $row['name'];
                 $price= $row['price'];
                 $detail= $row['detail'];
                 $imgpath= $row['imgpath'];
                 $uplodedBy= $row['uplodedBy'];

                 $status=mysqli_query($conn,"insert into orders(userid,pid,name,price,detail,imgpath,uplodedBy)
                  values($userid,$pid,'$name',$price,'$detail','$imgpath','$uplodedBy')");    
                  
                  
                  if($status){
                    echo "$name is added to order successfully!!!<br>";

                  }
}

?>