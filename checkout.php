<?php 
session_start();
include 'connection.php';
if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

// Get user details from session
$name = $_SESSION['username'];
$mobile = $_SESSION['phone'];
$email = $_SESSION['email'];
$address = isset($_SESSION['address']) ? $_SESSION['address'] : '';

$grandTotal = isset($_SESSION['grand_total']) ? $_SESSION['grand_total'] : 0.00;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Prevent duplicate form submission
    if (isset($_SESSION['order_submitted']) && $_SESSION['order_submitted'] === true) {
        header("Location: PayUMoney_form.php");
        exit();
    }

    $post_name    = $_POST['firstname'];
    $post_email   = $_POST['email'];
    $post_phone   = $_POST['phone'];
    $post_address = $_POST['address'];
    $amount       = $_POST['amount'];
    $userId       = $_SESSION['userid'];

    $sql = "INSERT INTO orders (user_id, fullname, email, phone, address, amount, status)
            VALUES (?, ?, ?, ?, ?, ?, 'Pending')";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issssd", $userId, $post_name, $post_email, $post_phone, $post_address, $amount);

    if ($stmt->execute()) {
        $_SESSION['order_id'] = $stmt->insert_id;

        // Store required PayU details
        $_SESSION['amount'] = $amount;
        $_SESSION['firstname'] = $post_name;
        $_SESSION['email'] = $post_email;
        $_SESSION['phone'] = $post_phone;
        $_SESSION['productinfo'] = 'Purchase from Sifa Clothing';

        // ✅ Prevent duplicate submissions
        $_SESSION['order_submitted'] = true;

        header("Location: PayUMoney_form.php");
        exit();
    } else {
        echo "<script>alert('Failed to store order: " . $stmt->error . "');</script>";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - Sifa Clothing</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- ✅ Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f8f9fa;
        }
        .checkout-container {
            margin-top: 50px;
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        h2 {
            font-weight: 600;
            margin-bottom: 30px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="checkout-container mx-auto" style="max-width: 600px;">
        <h2 class="text-center">Checkout</h2>

     <form method="post">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" class="form-control" name="firstname" value="<?= htmlspecialchars($name) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Mobile Number</label>
                <input type="text" class="form-control" name="phone" value="<?= htmlspecialchars($mobile) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Shipping Address</label>
                <textarea class="form-control" name="address" rows="3" required><?= htmlspecialchars($address) ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Total Amount</label>
               <input type="text" class="form-control" value="₹<?= number_format($grandTotal, 2) ?>" readonly>

                <input type="hidden" name="amount" value="<?= htmlspecialchars($grandTotal) ?>">
            </div>

          <button type="submit" class="btn btn-success btn-lg w-100" onclick="this.disabled=true; this.form.submit();">
    Proceed to Payment
</button>
        </form>
    </div>
</div>

</body>
</html>
