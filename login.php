<?php
require_once __DIR__ . '/../helper/helper.php';

include 'header.php';
?>

<div class="auth-page">

    <div class="auth-box">

        <h1>Welcome Back</h1>
        <p>Login to your GlowBeauty account</p>

        <?php if (isset($_GET['error'])): ?>
            <div class="error">
                <?= e($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <form action="../handlers/handleLogin.php" method="POST">

            <label>Email</label>
            <input type="email" name="email" required>

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn full-btn">
                Login
            </button>

        </form>

        <p>
            Don't have an account?
            <a href="register.php">Create Account</a>
        </p>

    </div>

</div>

<?php include 'footer.php'; ?>