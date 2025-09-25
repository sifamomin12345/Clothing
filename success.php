<?php
session_start();
include 'connection.php'; // Connect to your DB

$status = $_POST["status"];
$firstname = $_POST["firstname"];
$amount = $_POST["amount"];
$txnid = $_POST["txnid"];
$posted_hash = $_POST["hash"];
$key = $_POST["key"];
$productinfo = $_POST["productinfo"];
$email = $_POST["email"];
$salt = "UkojH5TS"; // Your salt

// Hash validation
if (isset($_POST["additionalCharges"])) {
    $additionalCharges = $_POST["additionalCharges"];
    $retHashSeq = $additionalCharges.'|'.$salt.'|'.$status.'|||||||||||'.$email.'|'.$firstname.'|'.$productinfo.'|'.$amount.'|'.$txnid.'|'.$key;
} else {
    $retHashSeq = $salt.'|'.$status.'|||||||||||'.$email.'|'.$firstname.'|'.$productinfo.'|'.$amount.'|'.$txnid.'|'.$key;
}

$hash = hash("sha512", $retHashSeq);

if ($hash != $posted_hash) {
    echo "<h3>Invalid Transaction. Please try again.</h3>";
    exit();
}

// ✅ Save to database
$stmt = $conn->prepare("INSERT INTO payments (txnid, amount, firstname, email, productinfo, status) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sdssss", $txnid, $amount, $firstname, $email, $productinfo, $status);
$stmt->execute();

// ✅ Clear user's cart
$user_id = $_SESSION['userid'] ?? null;
if ($user_id) {
    $deleteStmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
    $deleteStmt->bind_param("i", $user_id);
    $deleteStmt->execute();
}

// ✅ Send confirmation email
$subject = "Payment Confirmation - Order ID: $txnid";
$message = "Dear $firstname,\n\nThank you for your purchase.\n\nWe have received your payment of ₹$amount for the product: $productinfo.\n\nTransaction ID: $txnid\nOrder Status: $status\n\nThank you for shopping with us!\n\nTeam";
$headers = "From: sifaclothing@gmail.com";

mail($email, $subject, $message, $headers);

// ✅ Redirect to thank you page
header("Location: thankyou.php?txnid=" . urlencode($txnid));
exit();
?>
