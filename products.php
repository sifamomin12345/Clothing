<?php
ob_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include 'connection.php';
if (!file_exists('adminheader.php')) {
    die("Error: adminheader.php not found.");
}
include 'adminheader.php';

// Handle form submission for adding/updating products
// Handle form submission for adding/updating products
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $description = isset($_POST['description']) ? trim($_POST['description']) : '';
    $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
    $category = isset($_POST['category']) ? trim($_POST['category']) : '';
    $filepath = ''; // use this instead of $image

    // Handle file upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $targetDir = "uploads/";
        $filename = basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $filepath = $filename;
        } else {
            echo "Error uploading image.";
        }
    }

    if (!empty($name) && !empty($description) && $price > 0 && !empty($category)) {
        if ($id > 0) {
            // Update existing product
            if (!empty($filepath)) {
                $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ?, filepath = ? WHERE id = ?");
                $stmt->bind_param("ssdssi", $name, $description, $price, $category, $filepath, $id);
            } else {
                $stmt = $conn->prepare("UPDATE products SET name = ?, description = ?, price = ?, category = ? WHERE id = ?");
                $stmt->bind_param("ssdsi", $name, $description, $price, $category, $id);
            }
        } else {
            // Insert new product
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, category, published, filepath) VALUES (?, ?, ?, ?, 0, ?)");
            $stmt->bind_param("ssdss", $name, $description, $price, $category, $filepath);
        }

        if ($stmt->execute()) {
            header("Location: products.php");
            exit;
        } else {
            echo "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "Please fill in all fields correctly.";
    }
}

// Handle delete action
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("UPDATE products SET deleted = 1 WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: products.php");
    exit;
}

// Handle publish/unpublish
if (isset($_GET['publish']) || isset($_GET['unpublish'])) {
    if (isset($_GET['publish'])) {
        $id = intval($_GET['publish']);
        $publishStatus = 1;
    } else {
        $id = intval($_GET['unpublish']);
        $publishStatus = 0;
    }
    $stmt = $conn->prepare("UPDATE products SET published = ? WHERE id = ?");
    $stmt->bind_param("ii", $publishStatus, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: products.php");
    exit;
}

// Fetch products
$products = array();
$result = $conn->query("SELECT * FROM products WHERE deleted = 0");
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
ob_end_flush();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { padding: 30px; margin-left: 210px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .header h2 { font-size: 28px; }
        .header button { margin-right: 130px; padding: 10px 10px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .search-bar { margin: 20px 0; width:auto;}      
        .search-bar input { width: 90%; padding: 10px; font-size: 16px; }
        table { width: 90%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f0f0f0; }
        .actions a { margin-right: 10px; text-decoration: none; color: #007bff; }
        .actions a:hover { text-decoration: underline; }
        .modal { display: none; position: fixed; z-index: 1; padding-top: 100px; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.4); }
        .modal-content { background-color: #fefefe; margin: auto; padding: 20px; border: 1px solid #888; width: 400px; border-radius: 5px; }
        .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; }
        .close:hover, .close:focus { color: black; text-decoration: none; cursor: pointer; }
        .modal-content input[type="text"], .modal-content input[type="number"], .modal-content textarea, .modal-content select {
            width: 100%; padding: 10px; margin: 5px 0 15px 0; border: 1px solid #ccc; border-radius: 4px;
        }
        .modal-content button { background-color: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Manage Products</h2>
        <button onclick="openModal()">Add Product</button>
    </div>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search product by Title...">
    </div>

    <table>
        <thead>
        <tr><th>Sr No</th><th>Image</th><th>Name</th><th>Description</th><th>Price</th><th>Published</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php $srNo = 1; ?>
        <?php foreach ($products as $product): ?>
            <tr>
                <td><?= $srNo++ ?></td>
               <td><img src="uploads/<?= htmlspecialchars($product['filepath']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" style="width: 60px; height: auto;"></td>

                <td><?= htmlspecialchars($product['name']) ?></td>
                <td><?= htmlspecialchars($product['description']) ?></td>
                <td><?= number_format($product['price'], 2) ?></td>
                <td><?= $product['published'] ? 'Yes' : 'No' ?></td>
                <td class="actions">
                    <a href="#" onclick="editProduct(<?= $product['id'] ?>, '<?= htmlspecialchars(addslashes($product['name'])) ?>', '<?= htmlspecialchars(addslashes($product['description'])) ?>', <?= $product['price'] ?>, '<?= $product['category'] ?>')">Edit</a>
                    <a href="products.php?delete=<?= $product['id'] ?>" onclick="return confirm('Delete this product?')">Delete</a>
                    <?php if (!$product['published']): ?>
                        <a href="products.php?publish=<?= $product['id'] ?>">Publish</a>
                    <?php else: ?>
                        <a href="products.php?unpublish=<?= $product['id'] ?>">Unpublish</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="id" id="productId">

            <label for="category">Category:</label>
            <select name="category" id="productCategory" required>
                <option value="">-- Select Category --</option>
                <option value="Trousers">Trousers</option>
                <option value="Kurti">Kurti</option>
                <option value="Kurta_Set">Kurta_Set</option>
                <option value="T-shirts">T-shirts</option>
                <option value="Leggings">Leggings</option>
                <option value="Lehenga_Choli">Lehenga Choli</option>
            </select>

            <label for="name">Product Name:</label>
            <input type="text" name="name" id="productName" required>

            <label for="description">Description:</label>
            <textarea name="description" id="productDescription" required></textarea>

            <label for="price">Price:</label>
            <input type="number" name="price" id="productPrice" step="0.01" required>

            <label for="image">Image:</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit">Save</button>
        </form>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('input', function () {
        const filter = this.value.toLowerCase();
        const rows = document.querySelectorAll('table tbody tr');
        rows.forEach(row => {
            const title = row.cells[2].textContent.toLowerCase();
            row.style.display = title.includes(filter) ? '' : 'none';
        });
    });

    function openModal() {
        document.getElementById('productId').value = '';
        document.getElementById('productName').value = '';
        document.getElementById('productDescription').value = '';
        document.getElementById('productPrice').value = '';
        document.getElementById('productCategory').value = '';
        document.getElementById('productModal').style.display = 'block';
    }

    function closeModal() {
        document.getElementById('productModal').style.display = 'none';
    }

    function editProduct(id, name, description, price, category) {
        document.getElementById('productId').value = id;
        document.getElementById('productName').value = name;
        document.getElementById('productDescription').value = description;
        document.getElementById('productPrice').value = price;
        document.getElementById('productCategory').value = category;
        document.getElementById('productModal').style.display = 'block';
    }

    window.onclick = function(event) {
        const modal = document.getElementById('productModal');
        if (event.target === modal) {
            closeModal();
        }
    }
</script>
</body>
</html>