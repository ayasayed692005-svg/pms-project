<?php
require_once __DIR__ . '/../helper/helper.php';

include 'header.php';
?>

<div class="contact-page">

    <div class="contact-info">

        <p class="small-title">GET IN TOUCH</p>

        <h1>Contact GlowBeauty</h1>

        <p>
            Have a question about a product or your order?
            Send us a message.
        </p>

        <div class="contact-item">
            <strong>Email</strong>
            <span>support@glowbeauty.com</span>
        </div>

        <div class="contact-item">
            <strong>Phone</strong>
            <span>01000000000</span>
        </div>

    </div>

    <form class="contact-form">

        <label>Name</label>
        <input type="text" required>

        <label>Email</label>
        <input type="email" required>

        <label>Message</label>
        <textarea required></textarea>

        <button class="btn" type="submit">Send Message</button>

    </form>

</div>

<?php include 'footer.php'; ?>