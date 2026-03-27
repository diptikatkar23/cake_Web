<?php
include_once "../shared/connection.php";
include_once "../shared/customer-authguard.php";

$cname=$_GET['cname'];
echo"<h2> WELCOME , $cname!!!!</h2>";


echo"<table class='table'>
    <thead class='text-center'>
        <tr>
           
           
            <th scope='col'>name</th>
            <th scope='col'>orderid</th>
            <th scope='col'>price</th>
            <th scope='col'>cname</th>
            <th scope='col'>email</th>
            <th scope='col'>address</th>
            <th scope='col'>Message</th>
            
            <th scope='col'></th>
        </tr>
    </thead>

<tbody class='text-center'>";


$result=mysqli_query($conn,"select * from orderdetail where cname='$cname'");
while($row=mysqli_fetch_assoc($result)){
$name=$row['name'];
$orderid=$row['orderid'];
$price=$row['price'];
$cname=$row['cname'];
$email=$row['email'];
$address=$row['address'];
$Message=$row['Message'];

echo"

<tr>
<td>'$name'</td>
<td>'$orderid'</td>
<td>'$price' Rs</td>
<td>'$cname'</td>
<td>'$email'</td>
<td>'$address'</td>
<td>'$Message'</td>



  ";



}


?>
                 
                 
