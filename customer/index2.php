
<?php

include_once "../shared/connection.php";
$_SESSION['login_status']=false;
if(isset($_POST['submit3'])){

  $email=$_POST['email'];
  $message=$_POST['Message'];

  $query=mysqli_query($conn,"insert into customer_support(email,message) values('$email','$message')");
  if($query){
    echo"<script> alert('Messsage recorded successfully')</script>";
  }else{
    echo"<script>alert('There is an error')</script>";
  }
}

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv=" X-XA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cake website</title>
    <!--font awoeme cdn link-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!--custom css file link-->
    <link rel="stylesheet" href="style.css?v=74">
</head>
<body>
     <!--header sectione start page -->
     <header class="header">
        <a href="#" class="logo"><i class="fa-solid fa-cake-candles"></i>Samidha's cakes</a>
        <nav class="navbar">
            <a href="#">home</a>
            <a href="#ourshop">shop</a>
            <a href="#aboutus">about</a>
           
          
            <a href="#footer">contact</a>
            
        </nav>

        <div class ="icons">

            <div id="menu-btn" class="fas fa-bars"></div>
            
            <a href="viewcart.php"><div id="cart-btn" class="fas fa-shopping-cart"></div></a>

            <a href='register.html'><div id='login-btn' class='fas fa-user'></div></a>
           
            </div>
     </header>

   

     <!-- Home Section Start-->

     <section class="home" id="home">
        <div class="slides-container">

            <div class="slide active">
                <div class="content">
                    <span>Happiness is Only A Bite Away</span>
                    <h3>Upto 50% OFF</h3>
                   
                </div>
                <div class="img">
                    <img src="cake_PNG2.png" alt="">
                </div>
             </div>

             <div class="slide">
                <div class="content">
                    <span>Life is Short, eat the cake</span>
                    <h3>Upto 50% OFF</h3>
                  
                </div>
                <div class="img">
                    <img src="cake 11.png" alt="">
                </div>
             </div>

             <div class="slide">
                <div class="content">
                    <span>A bite Of Heaven</span>
                    <h3>Upto 50% OFF</h3>
                    
                </div>
                <div class="img">
                    <img src="cake 1.png" alt="">
                </div>
             </div>
        </div>

        <div id="next-slide" class="fas fa-angle-right" onclick="next()"></div>
        <div id="prev-slide" class="fas fa-angle-left" onclick ="next()"></div>
     </section>

     <section class="banner-container">

        <div class="banner">
            <img src="cc1.jpg" alt="">
            <div class="content">
            <span>Our Special Cakes</span>
            <h3>upto 50% of</h3>
            <a href="#ourcakes" class="btn" > more like this</a>
        </div>
        </div>

        <div class="banner">
            <img src="cc3.jpg" alt="">
            <div class="content">
            <span> Our Special Cakes</span>
            <h3>upto 50% of</h3>
            <a href="#ourcakes" class="btn">more like this</a>
        </div>
        </div>

        <div class="banner">
            <img src="cc2.jpg" alt="">
            <div class="content">
            <span> Our Special Cakes</span>
            <h3>upto 50% of</h3>
            <a href="#ourcakes" class="btn" >more like this </a>
            <div id="ourshop"></div>
        </div>
        </div>
        
        </section>

 <div class="heading">
            <h1>Our Shop</h1>
        </div>
<section class="category">

<h1 class="title">Our <span>Category</span></h1>


<div class="box-container">

    <a href="#" class="box">
        <img src="OIP (1).jpeg" alt="">
        <h3>Birthday Cakes</h3>
    </a>

    <a href="#" class="box">
        <img src="aniver.jpg" alt="">
        <h3>Anniversary Cakes</h3>
    </a>

    <a href="#" class="box">
        <img src="printed cke.jpg" alt="">
        <h3>Printed Cakes</h3>
    </a>

    <a href="#" class="box">
        <img src="baby shower cake.jpg" alt="">
        <h3>Baby Shower Cakes</h3>
    </a>

    <a href="#" class="box">
        <img src="doll cake.jpeg" alt="">
        <h3>2 Layer doll cakes</h3>
    </a>

    

    

</div>

</section>

<!--shop sectione-->


 
              <?php
              
               
                include_once "../shared/connection.php";
              
               $result= mysqli_query($conn,"select * from product");
               echo " <div id='ourcakes'></div>
               <section class='shop' id='shop'>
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
                <a href='product details.php'>
                 <div class='img'>
                   <img src='$imgpath'>
                   
                   </div>
                      <div class='content'>
                       <h3>$name</h3>
                       
                       <div class='price'> <span>Rs.$price1kg /-</span> </div>
                    
                       <a href='addcart.php?pid=$pid & price=$price1kg' class ='btn btn-danger'>Add To Cart</a>
                       <a href='product details.php?pid=$pid' class ='btn btn-danger'>view more</a>
                      
                      
                      </div>
                      <div id='aboutus'></div>
                 </div>
              
                    
               ";
                
               }
              echo "</div>
              </div>
              <div id='load-more'> Show More </div>
              </a>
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

            
    
                                                    
 
<div id="aboutus"></div>
<!--about part-->
<div class="heading">
  <h1>About us</h1>
</div>

<section class="about">
  <div class="img">
     <img src="about2.jpeg" alt="">
  </div>
  <div class="content">
    <span>welcome to our products</span>
    <h3>"Delightful delicacies just for you!!"</h3>
    <p>hii guys!!Samidha here,I am a home made cake baker.It's my simple and small business. hope you are enjoying our cakes.
      Here you get a cake for every occasion.
      We offer birthday cakes,Anniversary cakes,Cartoon cakes and many more within the 
      resonable price.And most important thing is all the cakes are eggless.So feel free to order❤️</p>
      
  </div></section>

  <!--Footer section-->
<div id="footer"></div>
  <footer>
  <div class="main-content">
   <div class="left box">
    <h2>Samidha's Cakes</h2>
    <div class="content">
      <p>
      Hope you are enjoying our cakes.
      </p>
           <div class="social">
    
            <a href ="https://wa.me/9322352874"><span class="fab  fa-whatsapp"></span></a>
            <a href ="https://www.instagram.com/samidhas_cakes/?hl=en"><span class="fab  fa-instagram"></span></a>
           
           </div>
    </div>
   </div>

   <div class="center box">
    <h2>Address</h2>
    <div class="content">
      <div class="place">
        <a href="https://www.google.com/maps/place/Om+sai+Regency/@18.9999211,73.136173,17.06z/data=!4m6!3m5!1s0x3be7e92570c6bf45:0xff5ff7deeccc12c!8m2!3d18.9998913!4d73.1409752!16s%2Fg%2F11td45swfx?entry=ttu"><span class="fas fa-map-marker-alt"></span></a>
      <span class="text">Sukhapur,Panvel</span>
      </div>

      <div class="phone">
        <a href="tel:9322352874"><span class="fas fa-phone-alt"></span></a>
        <span class="text">+91-9322352874</span>
      </div>

      <div class="email">
      <a href="mailto:samidhascakes@gmail.com">
      <span class="fa-solid fa-envelope"><a href="mailto:samidhascakes@gmail.com"></span></a>

     <span class="text">samidhascakes@gmail.com</span>
      </div>
    </div>
   </div>

   <div class="right box">
    <h2>Contact Us</h2>
    <div class="content">


   
      <form method="POST">
        <div class="email">
          <div class="text">Email *</div>
          <input type="email" name="email" required>
        </div>
        <div class="msg">
          <div class="text">Message *</div>
           <textarea name="Message" rows="2" cols="25" required></textarea>
           <div>
            <div class="btnss">
             <button type="submit3" name="submit3">Send</button>
           </div>

           </div>
        </div>
      </form>
    </div>
   </div>
   
  <!-- <div class="bottom">
    <div class="center">
      <span class="credit">Created by<a href="#">Dipti Katkar & Siddhi Hinge</a> |</span>
      <span class="far fa-copyright"></span><span> 2020 All rights reserved.</span>
    </div>
   </div>-->


  </div>
 </footer>

 <div class="bottom">
  <div class="center">
    <span class="credit">Created by <a href="#">Dipti Katkar & Siddhi Hinge</a> |</span>
    <span class="far fa-copyright"></span><span> 2020 All rights reserved.</span>
  </div>
 </div>

 





















<!--custom js file link-->
<script src="main2.js"></script>

</body>
</html>



<?php


?>
