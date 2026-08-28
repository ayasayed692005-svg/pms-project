<?php
require_once __DIR__ . '/../helper/helper.php';

include 'header.php';
?>

<div class="auth-page">

    <div class="auth-box">

        <h1>Create Account</h1>
        <p>Join GlowBeauty today</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?= e($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form action="../handlers/handleRegister.php" method="POST">

            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>

            <button type="submit" class="btn full-btn">
                Register
            </button>

        </form>

        <p>
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</div>

<?php include 'footer.php'; ?>