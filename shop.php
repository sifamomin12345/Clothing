<?php
include 'connection.php';
session_start();
include 'header.php';


// Initialize
$products = [];
$categories = [];


if (!isset($_SESSION['userid'])) {
    header("Location: login.php");
    exit();
}

$userId = $_SESSION['userid'];

if (!isset($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if (isset($_GET['action']) && $_GET['action'] === 'cart' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];
    $userId = $_SESSION['userid']; // Corrected session variable

    // Check if already in cart
    $checkQuery = "SELECT * FROM cart WHERE user_id = ? AND product_id = ?";
    $stmt = $conn->prepare($checkQuery);
    $stmt->bind_param("ii", $userId, $productId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Already in cart, optionally increase quantity
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND product_id = ?");
        $update->bind_param("ii", $userId, $productId);
        $update->execute();
    } else {
        // Insert into cart
        $insert = $conn->prepare("INSERT INTO cart (user_id, product_id) VALUES (?, ?)");
        $insert->bind_param("ii", $userId, $productId);
        $insert->execute();
    }

    $_SESSION['message'] = "Product added to cart.";
    header("Location: cart.php");
    exit;
}



if (isset($_GET['action']) && $_GET['action'] === 'add' && isset($_GET['id'])) {
    $productId = (int) $_GET['id'];
    
    if (!in_array($productId, $_SESSION['wishlist'])) {
        $_SESSION['wishlist'][] = $productId;
        $_SESSION['message'] = "Product added to wishlist.";
    } else {
        $_SESSION['message'] = "Product already in wishlist.";
    }
    header("Location: wishlist.php");
    exit;
}


// Handle both string and array for 'category'
if (isset($_GET['category'])) {
    if (is_array($_GET['category'])) {
        $categories = $_GET['category']; // from checkboxes
    } else {
        $categories[] = $_GET['category']; // from direct URL
    }
}

// Fetch products
if (!empty($categories)) {
    $placeholders = implode(',', array_fill(0, count($categories), '?'));
    $query = "SELECT * FROM products WHERE category IN ($placeholders) AND deleted = 0 AND published = 1";
    $stmt = $conn->prepare($query);

    // Handle dynamic parameters (older PHP compatibility)
    $types = str_repeat('s', count($categories));
    $params = array_merge([$types], $categories);

    $tmp = [];
    foreach ($params as $key => $value) {
        $tmp[$key] = &$params[$key];
    }

    call_user_func_array([$stmt, 'bind_param'], $tmp);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = $conn->query("SELECT * FROM products WHERE deleted = 0 AND published = 1");
}


// Store results
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        .product-card {
            border: 1px solid #ddd;
            border-radius: 10px;
            padding: 15px;
            margin: 10px 0;
            transition: 0.3s ease-in-out;
        }
        .product-card:hover {
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        .product-name {
            font-weight: bold;
            margin-top: 10px;
        }
        .price {
            color: green;
            font-weight: 600;
        }
        .filter-box {
    background-color: #fff;
    border: 1px solid #ddd;
    padding: 16px;
    border-radius: 8px;
    margin-bottom: 20px;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
}

.filter-title {
    display: block;
    font-weight: bold;
    font-size: 14px;
    margin-bottom: 12px;
    text-transform: uppercase;
    color: #333;
}

    </style>
</head>
<body>
    <<div class="container-fluid mt-4">
    <div class="row">
        <!-- Sidebar: Filters -->
        <div class="col-md-3">
            <h5 class="mb-3">FILTERS</h5>
            <hr>
            <form method="GET" action="" class="filter-form">
                <!-- CATEGORIES -->
                <div class="mb-3">
                    <div class="filter-box">
                        <strong class="filter-title">CATEGORIES</strong>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="Kurti" id="catKurti"
                            <?= in_array('Kurti', $categories) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="catKurti">Kurti</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="Trousers" id="catTrousers"
                            <?= in_array('Trousers', $categories) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="catTrousers">Trousers</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="Kurta_Set" id="catKurtaSet"
                            <?= in_array('Kurta_Set', $categories) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="catKurtaSet">Kurta Set</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="Lehenga_Choli" id="catLehengaCholi"
                            <?= in_array('Lehenga_Choli', $categories) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="catLehengaCholi">Lehenga Choli</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="category[]" value="T-Shirts" id="catTshirts"
                            <?= in_array('T-Shirts', $categories) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="catTshirts">T-Shirts</label>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
    <div class="filter-box">
        <strong class="filter-title">COLOR</strong>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Red" id="colorRed">
            <label class="form-check-label" for="colorRed">Red</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Blue" id="colorBlue">
            <label class="form-check-label" for="colorBlue">Blue</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Black" id="colorBlack">
            <label class="form-check-label" for="colorBlack">Black</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="White" id="colorWhite">
            <label class="form-check-label" for="colorWhite">White</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Green" id="colorGreen">
            <label class="form-check-label" for="colorGreen">Green</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Yellow" id="colorYellow">
            <label class="form-check-label" for="colorYellow">Yellow</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Pink" id="colorPink">
            <label class="form-check-label" for="colorPink">Pink</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Purple" id="colorPurple">
            <label class="form-check-label" for="colorPurple">Purple</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Orange" id="colorOrange">
            <label class="form-check-label" for="colorOrange">Orange</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Grey" id="colorGrey">
            <label class="form-check-label" for="colorGrey">Grey</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Brown" id="colorBrown">
            <label class="form-check-label" for="colorBrown">Brown</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Beige" id="colorBeige">
            <label class="form-check-label" for="colorBeige">Beige</label>
        </div>
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="color[]" value="Maroon" id="colorMaroon">
            <label class="form-check-label" for="colorMaroon">Maroon</label>
        </div>
    </div>
    </div>
                

                
                </form>
            </div>

        <!-- Product Grid -->
       <div class="col-md-9">
    <h4 class="mb-4">
      <?php
if (!empty($categories)) {
    echo "Showing: " . htmlspecialchars(implode(', ', $categories));
} else {
    echo "All Products";
}
?>
    </h4>
    <div class="row">
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <div class="col-12 col-sm-6 col-md-4 mb-4">
                    <div class="product-card text-center h-100 p-3 border rounded">
                        <?php
                        $baseImagePath = 'http://localhost:8080/Sifa_Clothing/uploads/';
                        $imageFile = !empty($product['filepath']) ? $product['filepath'] : 'default.jpg';
                        $imagePath = $baseImagePath . $imageFile;
                        ?>
                       <div style="height: 250px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
    <img 
        src="<?= htmlspecialchars($imagePath) ?>" 
        alt="<?= htmlspecialchars($product['name']) ?>" 
        style="max-width: 100%; max-height: 100%; object-fit: contain;"
    >
</div>

                        <div class="product-name mb-2"><?= htmlspecialchars($product['name']) ?></div>
                        <div class="price mb-3">₹<?= number_format($product['price'], 2) ?></div>
                        
                        <!-- Buttons -->
                        <div class="d-flex justify-content-center gap-2">
                        <a href="wishlist.php?action=add&id=<?= $product['id'] ?>" class="btn btn-outline-primary">Add to Wishlist</a>

<a href="?action=cart&id=<?= $product['id'] ?>" class="btn btn-primary btn-sm">
    <i class="bi bi-cart-plus"></i> Add to Cart
</a>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <p class="text-center text-muted">No products found in this category.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

    </div>
</div>



<script>
    // Auto-submit form when any checkbox is changed
    document.querySelectorAll('.filter-form input[type="checkbox"]').forEach(function(checkbox) {
        checkbox.addEventListener('change', function() {
            this.form.submit();
        });
    });
</script>
</body>
</html>
