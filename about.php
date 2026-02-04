<?php
// pho
include 'config.php';

session_start();

$user_id = $_SESSION['user_id'];

if(!isset($user_id)){
   header('location:login.php');
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>About</title>

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

   <link rel="stylesheet" href="css/style.css">

</head>
<body>
   
<?php include 'header.php'; ?>

<div class="heading">
   <h3>About us</h3>
</div>

<section class="about">

   <div class="flex">

      <div class="image">
         <img src="images/about_shop.jpg" alt="">
      </div>

      <div class="content">
   <h3>Why Choose Us?</h3>
   <br>
   <br>
   <p>👟 Why Choose KickTrack? 👟</p>
   <br>
   <p>✔ Wide Collection – Trendy, comfortable, and stylish shoes for all occasions!</p>
   <p>✔ Best Prices – Affordable footwear with amazing deals.</p>
   <p>✔ Fast Delivery – Get your favorite shoes delivered quickly!</p>
   <p>✔ Secure Payment – Safe and hassle-free transactions.</p>
   <p>✔ Customer Support – Friendly assistance for all your needs.</p>
   <p>Your perfect pair is just a click away! 🚀👞</p>
   <a href="contact.php" class="btn">Contact Us</a>
</div>


   </div>

</section>

<section class="reviews">

   <h1 class="title">Client's reviews</h1>

   <div class="box-container">

      <div class="box">
         <img src="images/pic-1.png" alt="">
         <p>Amazing shoe store with a fantastic collection! The staff was very helpful and guided me to find the perfect pair.  
            Will definitely shop here again! 👟✨</p>

         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Deepal Hapugala</h3>
      </div>

      <div class="box">
         <img src="images/user-3.png" alt="">
         <p>Loved the shoe collection here! Easy ordering process and fast delivery. The shoes were well-packaged and in perfect condition.  
            Highly recommend! 👟✨</p>

         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Amanda Indusarani</h3>
      </div>

      <div class="box">
         <img src="images/pic-3.png" alt="">
         <p>Excellent service and a vast variety of shoes. The website is user-friendly, and the checkout process is smooth.  
            Definitely coming back! 👟🛍️</p>

         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Ravi Perera</h3>
      </div>

      <div class="box">
         <img src="images/pic-4.png" alt="">
         <p>This shoe store offers great deals and discounts. I found some stylish pairs at amazing prices. The shipping was also very quick! 👟💨</p>
         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Nethmini Subhavi</h3>
      </div>

      <div class="box">
         <img src="images/user-2.png" alt="">
         <p>I love how well-organized this store is. The shoe recommendations were spot-on, and the customer service was fantastic.  
            A great experience! 👟✨</p>

         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Chanuka Pregeeth</h3>
      </div>

      <div class="box">
         <img src="images/user-1.png" alt="">
         <p>One of the best online shoe stores I’ve used. The product descriptions are detailed, and the delivery was faster than expected.  
            I’ll buy again! 👟🚀</p>

         <div class="stars">
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star"></i>
            <i class="fas fa-star-half-alt"></i>
         </div>
         <h3>Kaushani Gunarathne</h3>
      </div>

   </div>

</section>

<section class="authors">

<h1 class="title">Great Shoe Brands</h1>

<div class="box-container">

<div class="box">
   <img src="images/nikeLogo.png" alt="">
   <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
   </div>
   <h3>Nike</h3>
</div>

<div class="box">
   <img src="images/addidasLogo.png" alt="">
   <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
   </div>
   <h3>Adidas</h3>
</div>

<div class="box">
   <img src="images/pumaLogo.png" alt="">
   <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
   </div>
   <h3>Puma</h3>
</div>

<div class="box">
   <img src="images/reebokLogo.png" alt="">
   <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
   </div>
   <h3>Reebok</h3>
</div>

<div class="box">
   <img src="images/nbLogo.png" alt="">
   <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
   </div>
   <h3>New Balance</h3>
</div>

<div class="box">
   <img src="images/vansLogo.jpg" alt="">
   <div class="share">
      <a href="#" class="fab fa-facebook-f"></a>
      <a href="#" class="fab fa-twitter"></a>
      <a href="#" class="fab fa-instagram"></a>
      <a href="#" class="fab fa-linkedin"></a>
   </div>
   <h3>Vans</h3>
</div>

</div>


</section>


<?php include 'footer.php'; ?>

<script src="js/script.js"></script>

</body>
</html>