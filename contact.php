<?php include 'includes/header.php'; ?>

<section class="page-banner">
    <h1>Contact Us</h1>
    <p>We are located in <?php echo SITE_LOCATION; ?></p>
</section>

<section class="section">
    <div class="cards">
        <div class="card">
            <h3>WhatsApp</h3>
            <p>Chat with us directly.</p>
            <a class="btn" target="_blank" href="https://wa.me/<?php echo SITE_PHONE; ?>">Open WhatsApp</a>
        </div>
        <div class="card">
            <h3>SMS</h3>
            <p>Send us a text message.</p>
            <a class="btn" href="sms:+<?php echo SITE_PHONE; ?>">Send SMS</a>
        </div>
        <div class="card">
            <h3>Call</h3>
            <p>Speak to us now.</p>
            <a class="btn" href="tel:+<?php echo SITE_PHONE; ?>">Call Us</a>
        </div>
        <div class="card">
            <h3>Email</h3>
            <p><?php echo SITE_EMAIL; ?></p>
            <a class="btn" href="mailto:<?php echo SITE_EMAIL; ?>">Send Email</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>