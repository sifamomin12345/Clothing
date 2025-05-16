<div?php
include 'connection.php';//db connection
session_start();

?>

<html>
    <head>
        <title>clothing</title>
        <style>
            
            .carousel-inner img{
                width:100%;
                height: 550px;
                object-fit: cover;
                border-radius: 10px;
            }

            .carousel-indicators li{
                width: 12px;
                height: 12px;
                background-color:#fff;
                border-radius: 50%;
                margin: 0 6px;
                opacity: 0.5;

            }
            .carousel-indicators .active{
                background-color: #007bff;
                opacity: 1;
            }

            .carousel-control-prev-icon,
            .carousel-control-next-icon{
                background-color: rgba(0,0,0,0.6);
                border-radius: 50%;
                padding: 10px;
            }

            .carousel-control-prev,
            .carousel-control-next {
                 width: 5%; /* Shrinks the clickable area on the left/right side */
            }


            .product-name{
                font-size: 20px;
            }

            .product-card{
                padding: 10px;
                border-radius: 10px;
                background-color: #fff;
                box-shadow: 0 4px 8px rgba(0,0,0,0.1);
                margin-bottom: 30px;
                transition: transform 0.3s ease, box-shadow 0.3s ease;
            }

            .product-card:hover{
                transform: scale(1.05);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);

            } 

            .product-card img{
                object-fit: contain;
                width: 100%;
                height: 300px;
            }
        </style>

            <!-- Bootstrap CSS -->
        <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
        
            <!-- jQuery (must come first) -->
        <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

            <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

            <!-- FontAwesome CDN -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    </head>
       
        </head>
        <body>
        <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
            <a class="navbar-brand fw-bold" href="#">Sifa's  Boutique</a>

            <!-- Left nav links -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="Shop.php">Shop</a></li>
            <li class="nav-item"><a class="nav-link" href="About.php">About</a></li>
            <li class="nav-item"><a class="nav-link" href="Contact.php">Contact Us</a></li>
            </ul>

            <!-- Right-side content: Search + buttons -->
            <div class="d-flex align-items-center px-4">
            <!-- Search Bar -->
            <form class="d-flex me-5" action="search.php" method="GET">
                <input class="form-control" type="search" placeholder="Search products" name="query" required>
            </form>

                <!-- Admin Button -->
            <div class="d-flex gap-4">
    <a href="AdminLogin.php" class="btn btn-outline-primary me-3 text-center">
        <i class="fas fa-user-shield fa-2x"></i><br>
        <small>Admin</small>
    </a>
</div>

            <!-- Wishlist Button -->
            <button class="btn btn-outline-danger me-3">
                <i class="far fa-heart"></i><br><small>Wishlist</small>
            </button>

                <!-- Cart Button -->
            <button class="btn btn-outline-success">
                <i class="fas fa-shopping-cart"></i><br><small>Cart</small>
            </button>
            </div>
            </div>

        </nav>

          <div id="mycarousel" class="carousel slide" data-ride="carousel"> 
                    <ol class="carousel-indicators">
                        <li data-target="#mycarousel" data-slide-to="0" class="active"></li>
                        <li data-target="#mycarousel" data-slide-to="1"></li>
                        <li data-target="#mycarousel" data-slide-to="2"></li>
                    </ol>

                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="./Images/img1.jpg" alt="First Slide" class="d-block w-100">
                        </div>
                        <div class="carousel-item">
                            <img src="./Images/img2.jpg" alt="Second Slide" class="d-block w-100">
                        </div>

                        <div class="carousel-item">
                            <img src="./Images/img3.jpg" alt="Third Slide" class="d-block w-100">
                        </div>
                    </div>

                        <a class="carousel-control-prev" href="#mycarousel" role="button" data-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </a>
                        <a class="carousel-control-next" href="#mycarousel" role="button" data-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </a>
            </div>


                <div class="container mt-5">
                    <h2 class="text-center mb-5">Our Collection</h2>
                    <div class="row mb-4">

                        <div class="col-md-4">
                            <div class="product-card text-center">
                                <img src="./Images/Kurtis.jpeg">
                                <div class="product-name">Kurti</div>
                               
                                
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="product-card text-center">
                                <img src="./Images/trousers.jpeg">
                                <div class="product-name">Trousers</div>
                               
                               
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="product-card text-center">
                                <img src="./Images/Tshirts.jpg">
                                <div class="product-name">T Shirt's</div>
                               
                            </div>
                        </div>
                       
                    </div>    

                    <div class="row mb-4">
                        
                        <div class="col-md-4">
                            <div class="product-card text-center">
                                <img src="./Images/Kurta_Set.jpg">
                                <div class="product-name">Kurta Set</div>
                               
                               
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="product-card text-center">
                                <img src="./Images/leggings.jpg" alt="leggings">
                                <div class="product-name">leggings</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="product-card text-center">
                                <img src="./Images/Lehengacholi.jpg" alt="lehenga-choli">
                                <div class="product-name">Lehenga Choli</div>
                            </div>
                            
                        </div>

                    </div>

                    </div>

                </div>


    <footer class="bg-dark text-white pt-4 pb-3">
    <div class="container">
            <div class="row">
                 <!-- About Section -->
                <div class="col-md-4 mb-3">
                    <h5>About Us</h5>
                    <p>We offer quality products at the best prices. Shop with confidence!</p>
                </div>

                             <!-- Quick Links -->
                <div class="col-md-4 mb-3">
                    <h5>Quick Links</h5>
                        <ul class="list-unstyled">
                            <li><a href="index.php" class="text-white text-decoration-none">Home</a></li>
                            <li><a href="#" class="text-white text-decoration-none">Products</a></li>
                            <li><a href="Contact.php" class="text-white text-decoration-none">Contact</a></li>
                            <li><a href="#" class="text-white text-decoration-none">Login</a></li>
                        </ul>
                </div>

                        <!-- Contact Info -->
                <div class="col-md-4 mb-3">
                    <h5>Contact</h5>
                    <p>Email: info@example.com</p>
                    <p>Phone: +91 12345 67890</p>
                    <div>
                        <a href="#" class="text-white me-2"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-white me-2"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
    </div>

    <hr class="bg-light">
    <p class="text-center mb-0">&copy; 2025 Your Company. All Rights Reserved.</p>
  </div>
</footer>

            </body>
    </html>