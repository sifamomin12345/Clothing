<?php
$status = $_POST["status"];
$firstname = $_POST["firstname"];
$amount = $_POST["amount"];
$txnid = $_POST["txnid"];

$posted_hash = $_POST["hash"];
$key = $_POST["key"];
$productinfo = $_POST["productinfo"];
$email = $_POST["email"];
$salt = "UkojH5TS";

// Calculate hash
if (isset($_POST["additionalCharges"])) {
    $additionalCharges = $_POST["additionalCharges"];
    $retHashSeq = $additionalCharges . '|' . $salt . '|' . $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;
} else {
    $retHashSeq = $salt . '|' . $status . '|||||||||||' . $email . '|' . $firstname . '|' . $productinfo . '|' . $amount . '|' . $txnid . '|' . $key;
}

$hash = hash("sha512", $retHashSeq);

// Validate
if ($hash != $posted_hash || strtolower($status) !== 'failure') {
    $message = "Invalid Transaction. Please try again.";
} else {
    $message = "Transaction Failed. Transaction ID: $txnid";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment Failed</title>
</head>
<body>
    <h2 style="color:red;">Payment Failed</h2>
    <p><?= $message ?></p>
    <p>If you were charged, the amount will be refunded within 5-7 business days.</p>
    <a href="checkout.php" style="color:blue;">Go back to Checkout</a>
</body>
</html>
