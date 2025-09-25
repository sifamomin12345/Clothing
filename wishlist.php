<?php
session_start();

include 'connection.php';
include 'header.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['userid'];

if (isset($_GET['action']) && $_GET['action'] === 'cart' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];

    // Check if already in cart
    $checkQuery = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Already in cart, increase quantity
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $update->bind_param("ii", $userId, $productId);
        $update->execute();
    } else {
        // Insert into cart
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
        $insert->bind_param("ii", $userId, $productId);
        $insert->execute();
    }

    // ✅ Remove from wishlist after adding to cart
    $deleteWishlist = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $deleteWishlist->bind_param("ii", $userId, $productId);
    $deleteWishlist->execute();

    $_SESSION['message'] = "Product moved to cart.";
    header("Location: cart.php");
    exit;
}

// If user clicked "Add to Wishlist"
if (isset($_GET['action']) && $_GET['action'] == 'add' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];

    // Check if product exists
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->bind_param("i", $productId);
    $stmt->execute();
    $productResult = $stmt->get_result();

    if ($product = $productResult->fetch_assoc()) {
        // Check if already in wishlist
        $check = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?");
        $check->bind_param("ii", $userId, $productId);
        $check->execute();
        $checkResult = $check->get_result();

        if ($checkResult->num_rows === 0) {
            $insert = $conn->prepare("INSERT INTO wishlist (user_id, product_id, product_name, description, price, image_url)
                                      VALUES (?, ?, ?, ?, ?, ?)");
            $baseImagePath = 'http://localhost:8080/Sifa_Clothing/uploads/';
            $imageUrl = $baseImagePath . $product['filepath'];
            $insert->bind_param("iissds", $userId, $productId, $product['name'], $product['description'], $product['price'], $imageUrl);
            $insert->execute();
            $message = "Product added to wishlist!";

            // 🔥 Remove from cart if coming from cart
            if (isset($_GET['from_cart']) && $_GET['from_cart'] == 1) {
                $deleteCart = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
                $deleteCart->bind_param("ii", $userId, $productId);
                $deleteCart->execute();
            }
        } else {
            $message = "Product already in wishlist.";
        }
    } else {
        $message = "Product not found.";
    }
}


if (isset($_GET['action']) && $_GET['action'] == 'remove' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];
    $delete = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $delete->bind_param("ii", $userId, $productId);
    $delete->execute();
    $message = "Product removed from wishlist.";
}

// Fetch wishlist items
$sql = "SELECT * FROM wishlist WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Wishlist</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
.remove-x {
    position: absolute;
   
    right: 12px;
    color: red;
    text-decoration: none;
    font-weight: bold;
    font-size: 24px;
    z-index: 10;
}
.remove-x:hover {
    color: darkred;
}
.card {
    max-width: 300px;
    margin: auto;
    display: flex;
    flex-direction: column;
    height: 100%; /* Make height stretch within grid */
}

.card-body {
    flex: 1; /* Allow it to fill remaining space */
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.card-title {
    min-height: 2.4em; /* prevent layout shift with shorter titles */
}
@media (max-width: 768px) {
    .card {
        max-width: 100%;
    }
}


.card-text {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 3; /* number of lines */
    -webkit-box-orient: vertical;
    min-height: 3.6em; /* to maintain height consistency */
}

.card-img-top {
    width: 100%;
    height: 200px;
    object-fit: contain;
    background-color: #f8f8f8;
    padding: 5px;
     min-height: 200px;
}
.btn-cart {
    background-color: #0d6efd;
    color: #fff;
    font-size: 14px;
    font-weight: 500;
    padding: 6px 14px;
    border-radius: 8px;
    border: none;
    transition: all 0.3s ease-in-out;
    display: inline-flex;
    align-items: center;
    gap: 6px;

    margin-top: 10px;
    margin-left: auto;
    margin-right: auto; /* ✅ Centers the button */
}


.btn-cart:hover {
    background-color: #084298;
    color: #fff;
    transform: scale(1.03);
    text-decoration: none;
}


</style>

</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4 ms-4">Your Wishlist</h2> <!-- Adds left margin -->

    <?php if (isset($message)): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="row">
        <?php while ($row = $result->fetch_assoc()): ?>
   <div class="col-md-4 mb-4 d-flex">
    <div class="card w-100 position-relative">


        <a href="wishlist.php?action=remove&id=<?= $row['product_id'] ?>" 
           onclick="return confirm('Remove this item from your wishlist?');" 
           class="remove-x">×</a>
           
<img src="<?= isset($row['image_url']) ? $row['image_url'] : 'default.jpg' ?>" 
     class="card-img-top pt-4 mb-2" alt="Product Image">



        <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($row['product_name']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
            <p class="card-text"><strong>Price:</strong> ₹<?= htmlspecialchars($row['price']) ?></p>
 <a href="?action=cart&id=<?= $row['product_id'] ?>" class="btn-cart">
    <i class="bi bi-cart-plus"></i> Add to Cart
</a>


    
        </div>
    </div>
</div>

        <?php endwhile; ?>

        <?php if ($result->num_rows === 0): ?>
            <p>No items in your wishlist.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
