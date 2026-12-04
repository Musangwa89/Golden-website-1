<?php
$page_title = "Our Menu";
include "includes/header.php";
include "includes/db_connect.php";

$sql = "SELECT * FROM menu_items ORDER BY category, item_name";
$result = mysqli_query($conn, $sql);
?>

<section class="page-banner">
    <h1>Our Menu</h1>
    <p>Choose from our delicious selection of meals and drinks.</p>
</section>

<section class="section">
    <div class="menu-tools">
        <input type="text" id="searchBox" placeholder="Search for a meal...">

        <select id="categoryFilter">
            <option value="all">All Categories</option>
            <option value="Main Course">Main Course</option>
            <option value="Pizza">Pizza</option>
            <option value="Beverage">Beverage</option>
            <option value="Dessert">Dessert</option>
        </select>
    </div>

    <div class="food-grid" id="menuGrid">
        <?php if (mysqli_num_rows($result) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <div class="food-card menu-item"
                     data-name="<?php echo strtolower($row['item_name']); ?>"
                     data-category="<?php echo htmlspecialchars($row['category']); ?>">

                    <img src="images/<?php echo htmlspecialchars($row['image']); ?>"
                         alt="<?php echo htmlspecialchars($row['item_name']); ?>">

                    <div class="food-content">
                        <span class="category"><?php echo htmlspecialchars($row['category']); ?></span>
                        <h3><?php echo htmlspecialchars($row['item_name']); ?></h3>
                        <p><?php echo htmlspecialchars($row['description']); ?></p>
                        <strong>RWF <?php echo number_format($row['price']); ?></strong>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>No menu items found.</p>
        <?php endif; ?>
    </div>

    <p id="noResults" class="no-results">No matching meals found.</p>
</section>

<?php
mysqli_close($conn);
include "includes/footer.php";
?>