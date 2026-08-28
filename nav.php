<nav class="navbar">
    <div class="logo">
        <a href="index.php">Glow<span>Beauty</span></a>
    </div>

    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="product.php">Products</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </div>

    <div class="nav-actions">
        <?php if (isLoggedIn()): ?>
            <a href="profile.php">Profile</a>

            <?php if (isAdmin()): ?>
                <a href="product-create.php">Add Product</a>
            <?php endif; ?>

            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        <?php endif; ?>

        <a class="cart-link" href="cart.php">
            🛒 Cart
            <span><?= cartCount() ?></span>
        </a>
    </div>
</nav>