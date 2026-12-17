<?php include 'includes/header.php'; ?>

<section class="page-banner">
    <h1>Book an Appointment</h1>
    <p>Fill in the form and we will confirm with you</p>
</section>

<section class="section">
    <form id="bookingForm" class="form" data-phone="<?php echo SITE_PHONE; ?>">
        <label>Full name</label>
        <input type="text" id="name" required>

        <label>Phone number</label>
        <input type="tel" id="phone" required>

        <label>Service needed</label>
        <select id="service" required>
            <option value="">-- Choose a service --</option>
            <optgroup label="Home Services">
                <option>House Pest Control</option>
                <option>Seats Cleaning</option>
                <option>Carpet Cleaning</option>
                <option>Lawn Maintenance</option>
            </optgroup>
            <optgroup label="Agrisolutions">
                <option>Agronomy Consultancy</option>
                <option>Farm Pest Control</option>
                <option>Herbicides Purchase</option>
            </optgroup>
        </select>

        <label>Client type</label>
        <select id="clientType">
            <option>Home</option>
            <option>Farmer</option>
            <option>Company</option>
            <option>School</option>
            <option>Government Agency</option>
        </select>

        <label>Preferred date</label>
        <input type="date" id="date" required>

        <label>Location / address</label>
        <input type="text" id="location" required>

        <label>Extra details (optional)</label>
        <textarea id="details" rows="3"></textarea>

        <button type="submit" class="btn">Send Booking via WhatsApp</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>