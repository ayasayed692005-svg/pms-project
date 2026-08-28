<?php
require_once __DIR__ . '/../helper/helper.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

include 'header.php';
?>

<section class="section">

    <div class="section-title">
        <p>COMPLETE YOUR ORDER</p>
        <h2>Checkout</h2>
    </div>

    <div class="checkout-container">

        <form action="../handlers/processCheckout.php" method="POST" class="checkout-form">

            <label>Full Name</label>
            <input
                type="text"
                name="name"
                value="<?= e($_SESSION['user']['name']) ?>"
                required
            >

            <label>Email</label>
            <input
                type="email"
                name="email"
                value="<?= e($_SESSION['user']['email']) ?>"
                required
            >

            <label>Phone Number</label>
            <input type="text" name="phone" required>

            <label>Address</label>
            <textarea name="address" required></textarea>

            <label>Payment Method</label>

            <select name="payment">
                <option value="Cash on Delivery">Cash on Delivery</option>
                <option value="Credit Card">Credit Card</option>
            </select>

            <button type="submit" class="btn full-btn">
                Place Order
            </button>

        </form>

        <div class="checkout-summary">

            <h2>Your Order</h2>

            <?php foreach ($_SESSION['cart'] ?? [] as $id => $quantity): ?>

                <?php $product = getProduct($id); ?>

                <?php if ($product): ?>

                    <div class="checkout-item">
                        <span>
                            <?= e($product['name']) ?> × <?= $quantity ?>
                        </span>

                        <strong>
                            <?= number_format($product['price'] * $quantity) ?> EGP
                        </strong>
                    </div>

                <?php endif; ?>

            <?php endforeach; ?>

            <hr>

            <h2>
                Total:
                <?= number_format(cartTotal() + 50) ?> EGP
            </h2>

        </div>

    </div>

</section>

<?php include 'footer.php'; ?>