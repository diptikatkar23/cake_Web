<!DOCTYPE html>
<html lang="en">
<head>
<link href="style.css?v=32" rel="stylesheet" type="text/css" />
   <style>
    .card-text{
        height: 80px;
        overflow:hidden;
    }
    .pdtimg{
        width:100%;
        height:17rem;
    }
    </style>
</head>
<body>
  <!--<script>
     function confirmDelete(pid)
     {
      res=comfirm("Are you sure you want to delete this product???");
      if(res)
      {
        window.location='deleteproduct.php?pid=$(pid)';
      }
    }
    </script>-->
    
</body>
</html>


<?php

  include_once "../shared/authgaurd.php";
  include "menu.html";
  
 
  include_once "../shared/connection.php";

 $result= mysqli_query($conn,"select * from product");
 echo "<section class='shop' id='shop'>
 <h1 class='header2'> Our<span>Cakes</span> </h1> 
        <div class ='box-container'>
 ";

 while($row=mysqli_fetch_assoc($result)){
  $pid= $row['pid'];
   $name= $row['name'];
   $price= $row['price'];
   $detail= $row['detail'];
   $imgpath= $row['imgpath'];
   $price1kg=$row['price1kg'];
   echo "
   <div class='box'>
   <div class='img'>
     <img src='$imgpath'>
     
     </div>
        <div class='content'>
         <h3>$name</h3>

         <p class='detail'>$detail</p>       
           <div class='price'> <span>Rs.$price1kg /-</span> </div>
         
      
         <a href='deleteproduct.php?pid=$pid' class ='btn btn-danger'>delete</a>
         <i class='fa-solid fa-cart-shopping'></i>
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
   
?>