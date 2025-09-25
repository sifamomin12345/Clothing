<?php
include 'connection.php';
include 'adminheader.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $attrName = trim($_POST['attribute_name']);

    if (!empty($attrName)) {
        $stmt = $conn->prepare("INSERT INTO attributes (name) VALUES (?)");
        $stmt->bind_param("s", $attrName);
        if ($stmt->execute()) {
            $message = "Attribute added successfully!";
            $alertClass = "alert-success";
        } else {
            $message = "Failed to add attribute.";
            $alertClass = "alert-danger";
        }
    } else {
        $message = "Attribute name cannot be empty.";
        $alertClass = "alert-warning";
    }
}
?>

<div class="container d-flex justify-content-center align-items-center" style="min-height: 90vh;">
    <div class="card shadow-lg w-50">
        <div class="card-header bg-primary text-white text-center">
            <h4 class="mb-0">Add New Attribute</h4>
        </div>
        <div class="card-body">
            <?php if (isset($message)): ?>
                <div class="alert <?= $alertClass ?>"><?= $message ?></div>
            <?php endif; ?>

            <form method="post">
                <div class="form-group mb-3">
                    <label for="attribute_name" class="form-label fw-semibold">Attribute Name:</label>
                    <input type="text" class="form-control shadow-sm" id="attribute_name" name="attribute_name" placeholder="e.g. Size or Color" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Add Attribute</button>
                </div>
            </form>
        </div>
    </div>
</div>

