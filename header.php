<?php
include 'connection.php';

$searchResults = [];
$searchQuery = '';

if (isset($_GET['query'])) {
    $searchQuery = mysqli_real_escape_string($conn, $_GET['query']);
    $sql = "SELECT * FROM products WHERE product_name LIKE '%$searchQuery%'";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $searchResults[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sifa's Boutique</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">

    <!-- Bootstrap 5 JS + Popper -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
</head>

<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-4">
    <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="#">
        <img src="./Images/logo.jpg" alt="Logo" width="55" height="55" class="d-inline-block align-text-top">
        Sifa Clothing
    </a>

    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="Shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="about_us.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="Contact.php">ContactUs</a></li>
    </ul>

    <div class="d-flex align-items-center px-4">
        <!-- Search Bar -->
        <form class="d-flex me-5" action="search.php" method="GET">
            <input class="form-control" type="search" placeholder="Search products" name="query" required>
        </form>

        <div class="d-flex gap-4">
            <a href="AdminLogin.php" class="btn btn-outline-primary text-center">
                <i class="fas fa-user-shield fa-2x"></i><br>
                <small>Admin</small>
            </a>
            <a href="Wishlist.php" class="btn btn-outline-danger text-center">
                <i class="far fa-heart fa-2x"></i><br>
                <small>WishList</small>
            </a>
            <a href="Cart.php" class="btn btn-outline-success text-center">
                <i class="fas fa-shopping-cart fa-2x"></i><br>
                <small>Cart</small>
            </a>
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['username'])): ?>
                    <span class="text-white me-3">Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</span>
                    <a href="Logout.php" class="btn btn-outline-light">Logout</a>
                <?php else: ?>
                    <a href="Login.php" class="btn btn-outline-info text-center">
                        <i class="fas fa-sign-in-alt fa-2x"></i><br>
                        <small>Login/Register</small>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<!-- Display search results -->
<?php if (!empty($searchQuery)): ?>
    <div class="container mt-4">
        <h4>Search Results for: <span class="text-primary"><?= htmlspecialchars($searchQuery) ?></span></h4> 

        <?php if (count($searchResults) > 0): ?>
            <div class="row">
                <?php foreach ($searchResults as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card">
                            <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['product_name']) ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= htmlspecialchars($product['product_name']) ?></h5>
                                <p class="card-text">₹<?= htmlspecialchars($product['price']) ?></p>
                                <a href="product_detail.php?id=<?= $product['product_id'] ?>" class="btn btn-sm btn-primary">View</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No products found.</p>
        <?php endif; ?>
    </div>
<?php endif; ?>

</body>
</html>
