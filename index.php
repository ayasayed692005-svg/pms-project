<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/../helper/helper.php';

$products = getProducts();
$categories = array_unique(array_column($products, 'category'));

include 'header.php';
?>

<section class="hero">
    <div class="hero-content">
        <p class="small-title">WELCOME TO GLOWBEAUTY</p>
        <h1>Discover Your <span>Beauty</span></h1>
        <p>
            Find your favorite makeup products from the world's most popular beauty brands.
        </p>
        <a href="product.php" class="btn">Shop Now</a>
    </div>

    <div class="hero-image">
        <img src="https://images.unsplash.com/photo-1522335789203-aabd1fc54bc9?auto=format&fit=crop&w=900&q=80">
    </div>
</section>

<section class="section">
    <div class="section-title">
        <p>SHOP BY CATEGORY</p>
        <h2>Find What You Love</h2>
    </div>

    <div class="categories">
        <?php foreach ($categories as $category): ?>
            <a href="product.php?category=<?= urlencode($category) ?>" class="category-card">
                <h3><?= e($category) ?></h3>
                <span>Explore Products →</span>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <p>OUR PRODUCTS</p>
        <h2>Best Sellers</h2>
    </div>

    <div class="products-grid">
        <?php foreach (array_slice($products, 0, 8) as $product): ?>
            <div class="product-card">
                <div class="product-image">
                    <img src="<?= e($product['image']) ?>" alt="<?= e($product['name']) ?>">
                </div>

                <div class="product-info">
                    <span class="category"><?= e($product['category']) ?></span>
                    <h3><?= e($product['name']) ?></h3>
                    <p class="price"><?= number_format($product['price']) ?> EGP</p>

                    <a href="product.php?id=<?= $product['id'] ?>" class="product-btn">
                        View Product
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'footer.php'; ?>


