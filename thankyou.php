<?php
$txnid = $_GET['txnid'] ?? 'N/A';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Thank You</title>
</head>
<body>
  <h2>Thank You for Your Payment!</h2>
  <p>Your Transaction ID is: <strong><?= htmlspecialchars($txnid) ?></strong></p>
  <p>Your order will be processed shortly.</p>
  <a href="index.php">Continue Shopping</a>
</body>
</html>
