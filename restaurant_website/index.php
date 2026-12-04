<?php
$page_title = "Home";
include "includes/header.php";
?>

<section class="hero">
    <div class="hero-content">
        <p class="tagline">Fresh food. Warm moments.</p>
        <h1>Welcome to Golden Plate Restaurant</h1>
        <p>Enjoy delicious meals prepared with fresh ingredients in a friendly atmosphere.</p>
        <a href="menu.php" class="btn">Explore Our Menu</a>
    </div>
</section>

<section class="section">
    <div class="section-title">
        <h2>Why Choose Us?</h2>
        <p>Good food, simple service and a comfortable place to enjoy your meal.</p>
    </div>

    <div class="info-grid">
        <div class="info-card">
            <h3>Fresh Meals</h3>
            <p>We prepare our meals with carefully selected ingredients.</p>
        </div>
        <div class="info-card">
            <h3>Friendly Service</h3>
            <p>Our team is ready to make your visit comfortable and enjoyable.</p>
        </div>
        <div class="info-card">
            <h3>Easy Reservations</h3>
            <p>Book your table online quickly and easily.</p>
        </div>
    </div>
</section>

<section class="section light-section">
    <div class="section-title">
        <h2>Featured Meals</h2>
        <p>Try some of our popular dishes.</p>
    </div>

    <div class="food-grid">
        <div class="food-card">
            <img src="images/grilled chicken.jpeg" alt="Grilled Chicken">
            <div class="food-content">
                <h3>Grilled Chicken</h3>
                <p>Juicy grilled chicken served with vegetables and potatoes.</p>
                <strong>RWF 8,000</strong>
            </div>
        </div>

        <div class="food-card">
            <img src="images/pizza.jpeg" alt="Chicken Pizza">
            <div class="food-content">
                <h3>Chicken Pizza</h3>
                <p>Freshly baked pizza topped with chicken, cheese and vegetables.</p>
                <strong>RWF 9,000</strong>
            </div>
        </div>

        <div class="food-card">
            <img src="images/beef.jpeg" alt="Beef Steak">
            <div class="food-content">
                <h3>Beef Steak</h3>
                <p>Tender beef steak served with a fresh side salad.</p>
                <strong>RWF 10,000</strong>
            </div>
        </div>
    </div>
</section>

<?php include "includes/footer.php"; ?>