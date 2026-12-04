<?php
$page_title = "Table Reservation";
include "includes/header.php";
include "includes/db_connect.php";

$success = "";
$error = "";

$customer_name = "";
$email = "";
$phone = "";
$reservation_date = "";
$reservation_time = "";
$guests = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = trim($_POST["customer_name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $reservation_date = $_POST["reservation_date"];
    $reservation_time = $_POST["reservation_time"];
    $guests = $_POST["guests"];

    if ($customer_name == "" || $email == "" || $phone == "" ||
        $reservation_date == "" || $reservation_time == "" || $guests == "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!is_numeric($guests) || $guests < 1) {
        $error = "Number of guests must be at least 1.";
    } elseif ($reservation_date < date("Y-m-d")) {
        $error = "Reservation date cannot be in the past.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO reservations
            (customer_name, email, phone, reservation_date, reservation_time, guests)
            VALUES (?, ?, ?, ?, ?, ?)");

        mysqli_stmt_bind_param(
            $stmt,
            "sssssi",
            $customer_name,
            $email,
            $phone,
            $reservation_date,
            $reservation_time,
            $guests
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = "Your table reservation has been submitted successfully.";
            $customer_name = "";
            $email = "";
            $phone = "";
            $reservation_date = "";
            $reservation_time = "";
            $guests = "";
        } else {
            $error = "Sorry, the reservation could not be saved.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<section class="page-banner">
    <h1>Table Reservation</h1>
    <p>Reserve your table at Golden Plate Restaurant.</p>
</section>

<section class="section form-section">
    <div class="form-box">
        <h2>Book a Table</h2>
        <p>Please complete the form below.</p>

        <?php if ($success != ""): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="reservation.php" id="reservationForm">
            <label for="customer_name">Full Name</label>
            <input type="text" id="customer_name" name="customer_name"
                   value="<?php echo htmlspecialchars($customer_name); ?>" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="phone">Telephone Number</label>
            <input type="tel" id="phone" name="phone"
                   value="<?php echo htmlspecialchars($phone); ?>" required>

            <div class="form-row">
                <div>
                    <label for="reservation_date">Reservation Date</label>
                    <input type="date" id="reservation_date" name="reservation_date"
                           value="<?php echo htmlspecialchars($reservation_date); ?>" required>
                </div>

                <div>
                    <label for="reservation_time">Reservation Time</label>
                    <input type="time" id="reservation_time" name="reservation_time"
                           value="<?php echo htmlspecialchars($reservation_time); ?>" required>
                </div>
            </div>

            <label for="guests">Number of Guests</label>
            <input type="number" id="guests" name="guests" min="1" max="50"
                   value="<?php echo htmlspecialchars($guests); ?>" required>

            <button type="submit" class="btn">Reserve Table</button>
        </form>
    </div>
</section>

<?php
mysqli_close($conn);
include "includes/footer.php";
?>