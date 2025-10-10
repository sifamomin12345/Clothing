<?php
session_start();
include 'connection.php';
include 'header.php';

if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['userid'];
$phone = isset($_SESSION['phone']) ? $_SESSION['phone'] : '9999999999';
$email = isset($_SESSION['email']) ? $_SESSION['email'] : 'email@example.com';
$username = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// ==========================
// Handle Remove from Cart
// ==========================
if (isset($_GET['action']) && $_GET['action'] === 'remove' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];
    $delete = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $delete->bind_param("ii", $userId, $productId);
    $delete->execute();
    header("Location: cart.php");
    exit();
}

// ==========================
// Handle Move to Wishlist
// ==========================
if (isset($_GET['action']) && $_GET['action'] === 'movetowishlist' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];

    // Check if already in wishlist
    $check = $conn->prepare("SELECT * FROM wishlist WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $userId, $productId);
    $check->execute();
    $exists = $check->get_result()->num_rows > 0;

    if (!$exists) {
        // Add to wishlist
        $add = $conn->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $add->bind_param("ii", $userId, $productId);
        $add->execute();
    }

    // Remove from cart
    $delete = $conn->prepare("DELETE FROM cart WHERE user_id = ? AND product_id = ?");
    $delete->bind_param("ii", $userId, $productId);
    $delete->execute();

    header("Location: cart.php");
    exit();
}

// ==========================
// Fetch Cart Items
// ==========================
$sql = "SELECT c.*, p.name AS product_name, p.price, p.filepath 
        FROM cart c 
        JOIN products p ON c.product_id = p.id 
        WHERE c.user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container my-5">
    <h2 class="mb-4">My Cart</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover text-center align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Sr No</th>
                    <th>Product Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
               <?php
$sr = 1;
$grandTotal = 0;
$imageBase = 'http://localhost:8080/Sifa_Clothing/uploads/';

if ($result->num_rows > 0):
    while ($row = $result->fetch_assoc()):
        $total = $row['price'] * $row['quantity'];
        $grandTotal += $total;
?>
                <tr>
                    <td><?= $sr++ ?></td>
                    <td>
                        <img src="<?= $imageBase . htmlspecialchars($row['filepath']) ?>" 
                             alt="Product Image" 
                             width="80" height="80" style="object-fit: contain;">
                    </td>
                    <td><?= htmlspecialchars($row['product_name']) ?></td>
                    <td>₹<?= number_format($row['price'], 2) ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td>₹<?= number_format($total, 2) ?></td>
                    <td>
                        <a href="cart.php?action=remove&id=<?= $row['product_id'] ?>" 
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Remove this item from cart?');">
                           Remove
                        </a>
                        <a href="cart.php?action=movetowishlist&id=<?= $row['product_id'] ?>"
                           class="btn btn-warning btn-sm"
                           onclick="return confirm('Move this item to wishlist?');">
                           Move to Wishlist
                        </a>
                    </td>
                </tr>
<?php
    endwhile;
else:
?>
                <tr>
                    <td colspan="7">Your cart is empty.</td>
                </tr>
<?php endif; ?>
            </tbody>

            <?php if ($result->num_rows > 0): ?>
            <tfoot>
                <tr>
                    <td colspan="5" class="text-end"><strong>Grand Total:</strong></td>
                    <td colspan="2" class="text-start">₹<?= number_format($grandTotal, 2) ?></td>
                </tr>
                <tr>
                   <td colspan="7" class="text-end">
                         <a href="checkout.php" class="btn btn-primary btn-lg">Proceed to Checkout</a>
                    </td>
                </tr>
            </tfoot>
            <?php endif; ?>

        </table>
    </div>
</div>
</body>
</html>
