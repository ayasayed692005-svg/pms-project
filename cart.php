<?php
require_once __DIR__ . '/../helper/helper.php';

include 'header.php';
?>

<section class="section">
    <div class="section-title">
        <p>YOUR SHOPPING BAG</p>
        <h2>Shopping Cart</h2>
    </div>

    <?php if (empty($_SESSION['cart'])): ?>

        <div class="empty-state">
            <h2>Your Cart Is Empty</h2>
            <p>Start shopping and add your favorite products.</p>
            <a href="product.php" class="btn">Shop Now</a>
        </div>

    <?php else: ?>

        <div class="cart-container">

            <div class="cart-items">

                <?php foreach ($_SESSION['cart'] as $id => $quantity): ?>

                    <?php $product = getProduct($id); ?>

                    <?php if ($product): ?>

                        <div class="cart-item">

                            <img src="<?= e($product['image']) ?>">

                            <div class="cart-item-info">
                                <h3><?= e($product['name']) ?></h3>
                                <p><?= number_format($product['price']) ?> EGP</p>

                                <form action="../handlers/updateCart.php" method="POST">
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">

                                    <input
                                        type="number"
                                        name="quantity"
                                        value="<?= $quantity ?>"
                                        min="1"
                                        max="<?= $product['stock'] ?>"
                                    >

                                    <button class="small-btn">Update</button>
                                </form>

                                <a href="../handlers/removeFromCart.php?id=<?= $product['id'] ?>" class="remove">
                                    Remove
                                </a>
                            </div>

                            <strong>
                                <?= number_format($product['price'] * $quantity) ?> EGP
                            </strong>

                        </div>

                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <div class="cart-summary">
                <h2>Order Summary</h2>

                <div class="summary-row">
                    <span>Subtotal</span>
                    <strong><?= number_format(cartTotal()) ?> EGP</strong>
                </div>

                <div class="summary-row">
                    <span>Shipping</span>
                    <strong>50 EGP</strong>
                </div>

                <hr>

                <div class="summary-total">
                    <span>Total</span>
                    <strong><?= number_format(cartTotal() + 50) ?> EGP</strong>
                </div>

                <a href="checkout.php" class="btn full-btn">Checkout</a>
            </div>

        </div>

    <?php endif; ?>
</section>

<?php include 'footer.php'; ?>