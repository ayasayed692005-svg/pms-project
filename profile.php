<?php
require_once __DIR__ . '/../helper/helper.php';

if (!isLoggedIn()) {
    header('Location: login.php');
    exit;
}

include 'header.php';
?>

<div class="profile-page">

    <div class="profile-card">

        <div class="profile-avatar">
            <?= strtoupper(substr($_SESSION['user']['name'], 0, 1)) ?>
        </div>

        <h1><?= e($_SESSION['user']['name']) ?></h1>

        <p><?= e($_SESSION['user']['email']) ?></p>

        <span class="role">
            <?= e($_SESSION['user']['role']) ?>
        </span>

    </div>

    <?php if (isset($_GET['order']) && $_GET['order'] === 'success'): ?>

        <div class="success-box">
            <h2>Order Placed Successfully 🎉</h2>
            <p>
                Your order number is
                <strong><?= e($_SESSION['last_order']['id']) ?></strong>
            </p>
            <p>
                Total:
                <strong><?= number_format($_SESSION['last_order']['total']) ?> EGP</strong>
            </p>
        </div>

    <?php endif; ?>

</div>

<?php include 'footer.php'; ?>