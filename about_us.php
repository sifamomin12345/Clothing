<?php
session_start();
include 'header.php';

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>About Us</title>

  <!-- Bootstrap CSS CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.4.3/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    .welcome-section {
      background-color: #f9f9f9;
      padding: 50px 20px;
      margin-top: 100px;
      font-family: 'Helvetica Neue', Arial, sans-serif;
      text-align: center;
    }

    .welcome-section p {
      font-size: 1.3rem;
      margin-top: 20px;
    }
  </style>
</head>
<body>

  <div class="container welcome-section rounded">
    <h4>Welcome To Sifa Clothing</h4>
    <h1 class="mb-3">WHERE FASHION MEETS VALUE</h1>
    <p>Step into our store and discover a world of fashion that's as unique as you are.<br />Join us on this journey to redefine style, and let's make every day a fashion statement.</p>
  </div>

  <div class="container my-5">
    <div class="row align-items-center">
      
      <div class="col-md-5">
        <img src="./Images/about1.png" alt="About Sifa Clothing" class="img-fluid rounded" />
      </div>

      <div class="col-md-7">
        <h4>Experience the Unmatched Quality</h4>
        <p style="font-size: 22px;">At CINK, quality isn’t just a promise—it’s a commitment. From the finest fabrics to the latest designs, every piece is crafted to exceed expectations. Shopping at CINK means investing in style, quality, and confidence.</p>
      </div>

    </div>
  </div>

    <div class="container my-5">
    <div class="row align-items-center">
      

      <div class="col-md-7">
        <h4>International Fashion. Indian Roots</h4>
        <p style="font-size: 22px;">CINK blends international style with Indian soul—modern, stylish, and affordable. From chic casuals to elegant office wear, we offer something for everyone.</p>
      </div>

      <div class="col-md-5">
        <img src="./Images/about2.png" alt="About Sifa Clothing" class="img-fluid rounded" />
      </div>

      
    </div>
  </div>

   <div class="container my-5">
    <div class="row align-items-center">
      
      <div class="col-md-5">
        <img src="./Images/about3.jpg" alt="About Sifa Clothing" class="img-fluid rounded" />
      </div>

      <div class="col-md-7">
        <h4>Inclusivity in Fashion</h4>
        <p style="font-size: 22px;">Fashion is for everyone. CINK offers sizes from S to 4XL, celebrating all body types and empowering everyone to feel stylish and confident.</p>
      </div>

    </div>
  </div>

  
    <div class="container my-5">
    <div class="row align-items-center">
      

      <div class="col-md-7">
        <h4>Our Legacy</h4>
        <p style="font-size: 22px;">With over 40 years in fashion, CINK draws from a rich heritage of craftsmanship and passion, bringing you global trends with an Indian heart.</p>
      </div>

      <div class="col-md-5">
        <img src="./Images/about4.png" alt="About Sifa Clothing" class="img-fluid rounded" />
      </div>

      
    </div>
  </div>


  
   <div class="container my-5">
    <div class="row align-items-center">
      
      <div class="col-md-5">
        <img src="./Images/about5.png" alt="About Sifa Clothing" class="img-fluid rounded" />
      </div>

      <div class="col-md-7">
        <h4>Our Mission: Fashion Beyond Boundaries</h4>
        <p style="font-size: 22px;">CINK is more than a brand—it’s a movement. Inspired by global giants, we deliver premium fashion at affordable prices, making global trends accessible to everyone.</p>
      </div>

    </div>
  </div>

  

  <!-- Bootstrap JS Bundle CDN (optional, for interactive components) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.4.3/dist/js/bootstrap.bundle.min.js"></script>


  <?php include 'footer.php'; ?>
</body>
</html>
