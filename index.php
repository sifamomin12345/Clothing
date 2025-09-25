<?php
include 'connection.php'; // db connection
session_start();
include 'header.php'; // header content (e.g., navigation)
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clothing</title>
    <style>
        
        .carousel-inner img {
            padding:20px;
            height: 700px;
            object-fit: cover;
            border-radius: 10px;
        }

        .carousel-indicators li {
            width: 12px;
            height: 12px;
            background-color: #fff;
            border-radius: 50%;
            margin: 0 6px;
            opacity: 0.5;
        }

        .carousel-indicators .active {
            background-color: #007bff;
            opacity: 1;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: rgba(0, 0, 0, 0.6);
            border-radius: 50%;
            padding: 10px;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
        }

        .product-name {
            font-size: 20px;
        }

        .product-card {
            padding: 10px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .product-card:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .product-card img {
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




<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>



</head>

<body>

<!-- Carousel -->
<div id="mycarousel" class="carousel slide carousel-fade" data-ride="carousel">
    <ol class="carousel-indicators">
    <li data-target="#mycarousel" data-slide-to="0" class="active"></li>
    <li data-target="#mycarousel" data-slide-to="1"></li>
    <li data-target="#mycarousel" data-slide-to="2"></li>
    <li data-target="#mycarousel" data-slide-to="3"></li>
    </ol>

    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="./Images/userloginimg.jpg" alt="First Slide" class="d-block w-100">
        </div>
        <div class="carousel-item">
            <img src="./Images/45678.jpg" alt="Second Slide" class="d-block w-100">
        </div>
          <div class="carousel-item">
            <img src="./Images/78888.jpg" alt="Third Slide" class="d-block w-100">
        </div>
        <div class="carousel-item">
            <img src="./Images/5687.jpg" alt="fourth Slide" class="d-block w-100">
        </div>
    </div>

    <!-- Carousel items here -->

<a class="carousel-control-prev" href="#mycarousel" role="button" data-slide="prev">
  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
  <span class="sr-only">Previous</span>
</a>
<a class="carousel-control-next" href="#mycarousel" role="button" data-slide="next">
  <span class="carousel-control-next-icon" aria-hidden="true"></span>
  <span class="sr-only">Next</span>
</a>
</div>

<!-- Product Section -->
<div class="container mt-1">
    <h2 class="text-center mb-5">Our Collection</h2>
    <div class="row mb-4">
        <?php
        // Fetch categories from the database
        $sql = "SELECT * FROM categories";
        $result = $conn->query($sql);

        if ($result->num_rows > 0):
            while ($row = $result->fetch_assoc()):
        ?>
        <div class="col-md-4 mb-4">
            <a href="shop.php?category=<?= urlencode($row['slug']) ?>" style="text-decoration: none; color: inherit;">
                <div class="product-card text-center">
                    <img src="<?= htmlspecialchars($row['filepath']) ?>" alt="<?= htmlspecialchars($row['category_name']) ?>">
                    <div class="product-name"><?= htmlspecialchars($row['category_name']) ?></div>
                </div>
            </a>
        </div>
        <?php
            endwhile;
        else:
            echo "<p class='text-center'>No categories found.</p>";
        endif;
        ?>
    </div>
</div>



<?php include 'footer.php'; ?>

</body>
</html>
