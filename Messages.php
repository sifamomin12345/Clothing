<?php
include 'connection.php';
include 'adminheader.php';


// Select all messages
$sql = "SELECT u.userid,c.first_name, c.last_name, c.phone_number, Message FROM contact_us c JOIN user_tbl u ON c.email = u.emailid";

$stmt = $conn->prepare($sql);
if(!$stmt) {
    die("Prepare failed: " . $conn->error);
}
$stmt->execute();
$result = $stmt->get_result();
if(!$result) {
    die("Get result failed: " . $stmt->error);
}
?>
<html>
<head>
    <title>Customers Messages</title>
    <style>
       
        table {
            margin: 50px 50px;
            border-collapse: collapse;
            width: 80%;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: left;
        }
        th {
            background-color: #ddd;
        }
    </style>
</head>
<body>
    <div style="margin-left:240px; padding: 20px;">
    <h2 style="text-align:center;">Customers Messages</h2>
    <div style="overflow-x:auto;">
    <table>
        <thead>
            <tr>
                <th>Sr No</th>
                
                <th>Customer Name</th>
                <th>Phone Number</th>
                <th>Customer's Message</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $sr_no = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $sr_no++ . "</td>";
             
                echo "<td>" . htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone_number']) . "</td>";
                echo "<td>" . htmlspecialchars($row['Message']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
        </div>
</body>
</html>
