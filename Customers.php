<?php
include 'connection.php';
include 'adminheader.php';



// Delete user if 'id' is passed in the URL
if (isset($_GET['id'])) {
    $deleteId = $_GET['id'];

    if (is_numeric($deleteId)) {
        $stmt = $conn->prepare("DELETE FROM user_tbl WHERE userid = ?");
        $stmt->bind_param("i", $deleteId);

        if ($stmt->execute()) {
            echo "<script>alert('User deleted successfully!'); window.location='Customers.php';</script>";
            exit();
        } else {
            echo "<script>alert('Error deleting user: " . $conn->error . "');</script>";
        }
    } else {
        echo "<script>alert('Invalid user ID');</script>";
    }
}




// Fetch user list with optional search
if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = trim($_GET['search']);
    $searchParam = "%" . $search . "%";
    $sql = "SELECT * FROM user_tbl WHERE firstname LIKE ? OR lastname LIKE ? OR emailid LIKE ?";
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("Prepare failed: (" . $conn->errno . ") " . $conn->error);
    }

    $stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
    $stmt->execute();
    $result = $stmt->get_result();
} else{
    // Fetch all users if no search
    $result = $conn->query("SELECT * FROM user_tbl");
}
    

?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers List</title>
    <style>
        body {
            text-align: center;
        }
        table {
            width: auto;
            border-collapse: collapse;
            margin: 30px auto;
        }
        th, td {
            border: 1px solid;
            padding: 19px;
            text-align: left;
            font-size: 25px;
        }
        th {
            background-color: #f0f0f0;
        }
        a.button {
            padding: 10px;
            color: white;
            background-color: blue;
            text-decoration: none;
            border-radius: 4px;
        }
        a.button.delete {
            background-color: #dc3545;
        }
        input[type="text"], input[type="email"] {
            font-size: 25px;
            padding: 10px;
            width: 40%;
            margin: 10px 5px;
            border-radius: 8px;
        }
        input[type="submit"] {
            font-size: 25px;
            font-weight: bold;
            margin: 10px 5px;
            padding: 10px 20px;
            border-radius: 8px;
            background-color: rgb(31, 228, 77);
            border: none;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <h1>Customers</h1>
    <form method="GET" action="">
        <input type="text" name="search" placeholder="Search by name/email/phone" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <input type="submit" value="Filter">
        <a href="Customers.php" style="font-size:25px; font-weight:bold; margin: 10px 5px; padding: 10px 20px; background-color:#ff6666; color:white; border-radius:8px; text-decoration:none;">Reset</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo htmlspecialchars($row['userid']); ?></td>
                <td><?php echo htmlspecialchars($row['firstname'] . ' ' . $row['lastname']); ?></td>
                <td><?php echo htmlspecialchars($row['emailid']); ?></td>
                <td>
                 
                    <a href="Customers.php?id=<?php echo $row['userid']; ?>" class="button delete" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </tbody>
    </table>

    <!-- Edit Panel -->
    <div id="editPanel" style="
        position: fixed;
        right: 0;
        top: 0;
        width: 500px;
        height: 100%;
        background: lightblue;
        border-left: 1px solid #ccc;
        box-shadow: -2px 0 10px rgba(0,0,0,0.1);
        padding: 40px;
        display: none;
        z-index: 999;
    ">
        <h2>Update Customer</h2>
        <form method="POST">
            <input type="hidden" id="editUserId" name="userid">
            <label>Name</label><br>
            <input type="text" id="editName" name="name" style="width: 100%; padding: 10px; margin-bottom: 10px;" required><br>
            <label>Email</label><br>
            <input type="email" id="editEmail" name="email" style="width: 100%; padding: 10px; margin-bottom: 10px;" required><br>
         
            <button type="button" onclick="closeEditPanel()" style="padding: 10px 20px; background-color: gray; color: white; border: none; border-radius: 4px; margin-left: 10px;">Cancel</button>
        </form>
    </div>

  
</body>
</html>
