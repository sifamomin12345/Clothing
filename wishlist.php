<?php
session_start();
include 'connection.php';
include 'header.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['userid'];

// Add to cart from wishlist
if (isset($_GET['action']) && $_GET['action'] === 'cart' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];

    // Check if already in cart
    $stmt = $conn->prepare("SELECT * FROM cart WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $update->bind_param("ii", $userId, $productId);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
        $insert->bind_param("ii", $userId, $productId);
        $insert->execute();
    }

    // Remove from wishlist
    $deleteWishlist = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $deleteWishlist->bind_param("ii", $userId, $productId);
    $deleteWishlist->execute();

    $_SESSION['message'] = "Product moved to cart.";
    header("Location: wishlist.php");
    exit;
}

// Remove from wishlist
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];
    $delete = $conn->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
    $delete->bind_param("ii", $userId, $productId);
    $delete->execute();
    $_SESSION['message'] = "Product removed from wishlist.";
    header("Location: wishlist.php");
    exit;
}

// Fetch wishlist items with product details
$sql = "SELECT w.product_id, p.name AS product_name, p.description, p.price, p.filepath
        FROM wishlist w
        JOIN products p ON w.product_id = p.id
        WHERE w.user_id = ?";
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
.remove-x:hover { color: darkred; }
.card {
    max-width: 300px;
    margin: auto;
    display: flex;
    flex-direction: column;
    height: 100%;
}
.card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}
.card-title { min-height: 2.4em; }
@media (max-width: 768px) { .card { max-width: 100%; } }
.card-text {
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    min-height: 3.6em;
}
.card-img-top {
    width: 100%;
    height: 200px;
    object-fit: contain;
    background-color: #f8f8f8;
    padding: 5px;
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
    margin-right: auto;
}
.btn-cart:hover {
    background-color: #084298;
    transform: scale(1.03);
    text-decoration: none;
}
</style>
</head>
<body>

<div class="container mt-4">
    <h2 class="mb-4 ms-4">Your Wishlist</h2>

    <?php if (isset($_SESSION['message'])): ?>
        <div class="alert alert-info"><?= htmlspecialchars($_SESSION['message']) ?></div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 mb-4 d-flex">
                    <div class="card w-100 position-relative">
                        <!-- Remove button -->
                        <a href="wishlist.php?action=remove&id=<?= $row['product_id'] ?>" 
                           onclick="return confirm('Remove this item from your wishlist?');" 
                           class="remove-x">×</a>

                        <!-- Product Image -->
                        <img src="<?= 'http://localhost:8080/Sifa_Clothing/uploads/' . htmlspecialchars($row['filepath']) ?>" 
                             class="card-img-top pt-4 mb-2" alt="<?= htmlspecialchars($row['product_name']) ?>">

                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($row['product_name']) ?></h5>
                            <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                            <p class="card-text"><strong>Price:</strong> ₹<?= number_format($row['price'], 2) ?></p>
                            <a href="?action=cart&id=<?= $row['product_id'] ?>" class="btn-cart">
                                <i class="bi bi-cart-plus"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="ms-4">No items in your wishlist.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
