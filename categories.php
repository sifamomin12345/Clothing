<?php 
ob_start(); 
// Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Include dependencies
include 'connection.php'; 
if (!file_exists('adminheader.php')) {
    die("Error: adminheader.php not found.");
}
include 'adminheader.php'; 

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $category = htmlspecialchars(trim($_POST['category']));
    $description = htmlspecialchars(trim($_POST['description']));
    $slug = htmlspecialchars(trim($_POST['slug']));

    // Handle file upload
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
        $mimeType = mime_content_type($_FILES['image']['tmp_name']);
        if (!in_array($mimeType, $allowedTypes)) {
            die("Invalid file type. Only JPG, PNG, and GIF are allowed.");
        }

        $uploadDir = 'uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }
        $filename = uniqid() . '_' . basename($_FILES['image']['name']);
        $image = $uploadDir . $filename;
        move_uploaded_file($_FILES['image']['tmp_name'], $image);
    }

    if ($id > 0) {
        // Update existing category
        if ($image) {
            $sql = "UPDATE categories SET category_name = ?, description = ?, slug = ?, filepath = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssssi", $category, $description, $slug, $image, $id);
        } else {
            $sql = "UPDATE categories SET category_name = ?, description = ?, slug = ? WHERE id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssi", $category, $description, $slug, $id);
        }
    } else {
        // Insert new category
        if ($image) {
            $sql = "INSERT INTO categories (category_name, description, slug, filepath) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $category, $description, $slug, $image);
        } else {
            $sql = "INSERT INTO categories (category_name, description, slug) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sss", $category, $description, $slug);
        }
    }

    if ($stmt) {
        $stmt->execute();
        $stmt->close();
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    } else {
        echo "SQL error: " . $conn->error;
    }
}

// Handle category deletion
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    // Delete file associated with the category (optional but recommended)
    $stmt = $conn->prepare("SELECT filepath FROM categories WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->bind_result($filepath);
    if ($stmt->fetch() && file_exists($filepath)) {
        unlink($filepath); // Delete the image file
    }
    $stmt->close();

    // Now delete the category
    $stmt = $conn->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    $stmt->execute();
    $stmt->close();

    // Redirect to avoid re-submission
    header("Location: " . $_SERVER['PHP_SELF']);
    exit;
}

ob_end_flush(); 
?>
<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }

        .container {
            padding: 40px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin-left: 240px;
            font-size: 32px;
        }

        .header > div {
            display: flex;
            gap: 10px;
            margin-right: 240px;
        }

        .header button {
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 14px;
            cursor: pointer;
        }

        .header button:first-of-type {
            background-color: #007bff;
            color: white;
        }

        #editBtn {
            background-color: #ffc107;
            color: black;
        }

        #deleteBtn {
            background-color: #dc3545;
            color: white;
        }

        .search-bar {
            margin-left: 200px;
            margin: 20px 0;
        }

        .search-bar input {
            margin-left: 200px;
            width: 90%;
            padding: 10px;
            font-size: 16px;
        }

        table {
            margin-left: 200px;
            width: 90%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 16px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            color: #888;
        }

        .id-tag {
            font-family: monospace;
            background: #eee;
            padding: 4px 8px;
            border-radius: 4px;
        }

        #categoryForm {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            z-index: 1000;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
            width: 300px;
        }

        #categoryForm input[type="text"],
        #categoryForm input[type="file"],
        #categoryForm input[type="submit"] {
            width: 100%;
            margin: 10px 0;
            padding: 10px;
            box-sizing: border-box;
        }

        #categoryForm .close-btn {
            float: right;
            cursor: pointer;
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2>Categories</h2>
        <div>
            <button onclick="showForm()">Create New</button>
            <button id="editBtn" style="display:none;" onclick="editCategory()">Edit</button>
            <button id="deleteBtn" style="display:none;" onclick="deleteCategory()">Delete</button>
        </div>
    </div>

    <div class="search-bar">
        <input type="text" id="searchInput" placeholder="Search by Title...">
    </div>

    <div id="categoryForm">
        <span class="close-btn" onclick="hideForm()">×</span>
        <form method="post" enctype="multipart/form-data">
            <input type="hidden" name="id">
            <input type="text" name="category" placeholder="Enter Category Name" required>
            <input type="text" name="description" placeholder="Description" required>
            <input type="text" name="slug" placeholder="Slug" required>
            <input type="file" name="image" accept="image/*">
            <input type="submit" value="Submit">
        </form>
    </div>

    <table>
        <thead>
        <tr>
            <th>Select</th>
            <th>Title</th>
            <th>ID</th>
            <th>Description</th>
            <th>Image</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $result = $conn->query("SELECT * FROM categories");
        while ($row = $result->fetch_assoc()) {
            echo "<tr 
                data-id='{$row['id']}' 
                data-name='{$row['category_name']}' 
                data-description='{$row['description']}' 
                data-slug='{$row['slug']}'>
                <td><input type='radio' name='selectCategory' onchange='handleSelect(this)'></td>
                <td>{$row['category_name']}</td>
                <td class='id-tag'>{$row['id']}</td>
                <td>{$row['description']}</td>
                <td><img src='{$row['filepath']}' alt='Image' style='width:50px;height:auto;'></td>
            </tr>";
        }
        $conn->close(); // Close the DB connection
        ?>
        </tbody>
    </table>
</div>

<script>
    function showForm(isEdit = false) {
        const form = document.querySelector('#categoryForm form');
        if (!isEdit) {
            form.reset();
            form.querySelector('[name="id"]').value = '';
        }
        document.getElementById("categoryForm").style.display = "block";
    }

    function hideForm() {
        document.getElementById("categoryForm").style.display = "none";
    }

    let selectedRow = null;

    function handleSelect(radio) {
        const row = radio.closest('tr');
        selectedRow = row;
        document.getElementById('editBtn').style.display = 'inline-block';
        document.getElementById('deleteBtn').style.display = 'inline-block';
    }

    function editCategory() {
        if (!selectedRow) return;
        const form = document.querySelector('#categoryForm form');
        form.querySelector('[name="id"]').value = selectedRow.getAttribute('data-id');
        form.querySelector('[name="category"]').value = selectedRow.getAttribute('data-name');
        form.querySelector('[name="description"]').value = selectedRow.getAttribute('data-description');
        form.querySelector('[name="slug"]').value = selectedRow.getAttribute('data-slug');
        showForm(true);
    }

    function deleteCategory() {
        if (!selectedRow) return;
        const id = selectedRow.getAttribute('data-id');
        if (confirm("Are you sure you want to delete this category?")) {
         window.location.href = `?delete_id=${id}`;
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const filter = this.value.toLowerCase();
                const rows = document.querySelectorAll('table tbody tr');
                rows.forEach(row => {
                    const title = row.cells[1].textContent.toLowerCase();
                    row.style.display = title.includes(filter) ? '' : 'none';
                });
            });
        }
    });
</script>
</body>
</html>
