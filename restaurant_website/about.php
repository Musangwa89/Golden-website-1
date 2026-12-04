<?php
$page_title = "About Us";
include "includes/header.php";
?>

<section class="page-banner">
    <h1>About Us</h1>
    <p>Learn more about Golden Plate Restaurant.</p>
</section>

<section class="section two-column">
    <div>
        <h2>Our Story</h2>
        <p>Golden Plate Restaurant is a local restaurant created to provide tasty meals and friendly service to our customers.</p>
        <p>We believe that a good restaurant is more than food. It is a place where people can meet, relax and create memorable moments.</p>
    </div>

    <div class="about-image">
        <img src="images/back.jpeg" alt="Golden Plate Restaurant">
    </div>
</section>

<section class="section light-section">
    <div class="info-grid">
        <div class="info-card">
            <h2>Our Mission</h2>
            <p>To serve fresh, affordable and delicious meals while providing friendly customer service.</p>
        </div>

        <div class="info-card">
            <h2>Our Vision</h2>
            <p>To become a trusted restaurant known for quality food and excellent service.</p>
        </div>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <h2>Our Services</h2>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3>Dine-In</h3>
            <p>Enjoy your meal in our comfortable restaurant.</p>
        </div>
        <div class="info-card">
            <h3>Table Reservations</h3>
            <p>Reserve your table before visiting us.</p>
        </div>
        <div class="info-card">
            <h3>Small Events</h3>
            <p>We can provide a comfortable place for small celebrations and meetings.</p>
        </div>
    </div>
</section>

<section class="section light-section">
    <div class="section-title">
        <h2>Opening Hours</h2>
    </div>

    <table class="hours-table">
        <tr><th>Day</th><th>Opening Hours</th></tr>
        <tr><td>Monday - Friday</td><td>10:00 AM - 9:00 PM</td></tr>
        <tr><td>Saturday</td><td>10:00 AM - 10:00 PM</td></tr>
        <tr><td>Sunday</td><td>11:00 AM - 8:00 PM</td></tr>
    </table>
</section>

<?php include "includes/footer.php"; ?>