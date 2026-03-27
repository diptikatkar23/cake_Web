<!DOCTYPE html>
<html lang="en">
<head>
     <!--custom css file link-->
     <link href="style.css?v=09" rel="stylesheet" type="text/css" />
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
   <style>
    .total{
        font-size:2rem;
        font-weight:bold;
       text-align:center;
    }

    

    #load-more2{
        align-items: center;
    margin-top:1rem;
    padding: .1rem 1rem;
    display:flex;
    justify-content:center;
    place-items:center;
    background:var(--Chinapink);
    color:#fff;
    font-size: 1.7rem;
    font-weight: bold;
    cursor: pointer;
    width:fit-content;
    height: fit-content;
    }
    .detail{
      font-size:1rem;
    }
    </style>
</head>
<body>
    
</body>
</html>

<?php

include_once "../shared/customer-authguard.php";
include "../shared/connection.php";

$userid=$_SESSION['userid'];

$total=0;

$result=mysqli_query($conn,"select * from cart join product on cart.pid=product.pid where userid=$userid");
echo "<section class='shop' id='shop'>
 <h1 class='header2'> Your<span>Cart</span> </h1> 
        <div class ='box-container'>
 ";
while($row=mysqli_fetch_assoc($result))
{
    $cartid= $row['cartid'];
    $pid= $row['pid'];
                 $name= $row['name'];
                 $price= $row['price'];
                 $detail= $row['detail'];
                 $imgpath= $row['imgpath'];
                 $price1kg=$row['price1kg'];

                 $total=$total+$price;
                 echo "
                 <div class='box'>
                 <div class='img'>
                   <img src='$imgpath'>
                   
                   </div>
                      <div class='content'>
                       <h3>$name</h3>
                       <p class='detail'>$detail</p>
                       <div class='price'> <span>Rs.$price1kg /-</span> </div>
                    
                       <a href='deletecart.php?cartid=$cartid' class ='btn btn-danger'>Remove From Cart</a>
                       <a href='product details.php?pid=$pid' class ='btn btn-danger'>view more</a>
                    
                      </div>
                     
                 </div>
                    
               ";
                
               }
              echo "</div>
              </div>
              <div id='load-more'> Show More </div>
                 <script>
                 let loadMoreBtn = document.querySelector('#load-more');
                 let currentItem = 3;
                                                              
                 loadMoreBtn.onclick = () =>{
                         let boxes = [...document.querySelectorAll('.shop .box-container .box')];
                                                                   
                         for (var i = currentItem; i < currentItem + 3; i++){
                         boxes[i].style.display = 'inline-block';
                                                              
                       }
                                                                   
                       currentItem += 3;
                     if(currentItem >= boxes.length){
                      loadMoreBtn.style.display='none'
                        }
                                                                
                       }
              </script>  
              </section>";

              echo"</div>";

  
?>
