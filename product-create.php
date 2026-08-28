<?php
require_once __DIR__ . '/../helper/helper.php';

if (!isAdmin()) {
    header('Location: login.php');
    exit;
}

include 'header.php';
?>

<div class="auth-page">

    <div class="auth-box">

        <h1>Add New Product</h1>

        <form action="../handlers/createProduct.php" method="POST">

            <label>Product Name</label>
            <input type="text" name="name" required>

            <label>Category</label>
            <select name="category" required>
                <option value="Face">Face</option>
                <option value="Eyes">Eyes</option>
                <option value="Lips">Lips</option>
                <option value="Brows">Brows</option>
            </select>

            <label>Price</label>
            <input type="number" name="price" required>

            <label>Stock</label>
            <input type="number" name="stock" required>

            <label>Image URL</label>
            <input type="url" name="image" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <button type="submit" class="btn full-btn">
                Add Product
            </button>

        </form>

    </div>

</div>

<?php include 'footer.php'; ?>