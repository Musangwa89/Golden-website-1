<?php
$page_title = "Contact Us";
include "includes/header.php";
include "includes/db_connect.php";

$success = "";
$error = "";

$customer_name = "";
$email = "";
$subject = "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer_name = trim($_POST["customer_name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if ($customer_name == "" || $email == "" || $subject == "" || $message == "") {
        $error = "Please fill in all fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO messages
            (customer_name, email, subject, message)
            VALUES (?, ?, ?, ?)");

        mysqli_stmt_bind_param(
            $stmt,
            "ssss",
            $customer_name,
            $email,
            $subject,
            $message
        );

        if (mysqli_stmt_execute($stmt)) {
            $success = "Thank you! Your message has been sent successfully.";
            $customer_name = "";
            $email = "";
            $subject = "";
            $message = "";
        } else {
            $error = "Sorry, your message could not be saved.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<section class="page-banner">
    <h1>Contact Us</h1>
    <p>We would love to hear from you.</p>
</section>

<section class="section two-column">
    <div class="contact-details">
        <h2>Get in Touch</h2>
        <p><strong>Address:</strong> KG 123 Street, Kigali, Rwanda</p>
        <p><strong>Phone:</strong> +250 791 000 000</p>
        <p><strong>Email:</strong> info@goldenplate.rw</p>
        <p><strong>Opening Hours:</strong> Monday - Sunday</p>
    </div>

    <div class="form-box">
        <h2>Send a Message</h2>

        <?php if ($success != ""): ?>
            <div class="success-message"><?php echo $success; ?></div>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="contact.php" id="contactForm">
            <label for="customer_name">Full Name</label>
            <input type="text" id="customer_name" name="customer_name"
                   value="<?php echo htmlspecialchars($customer_name); ?>" required>

            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($email); ?>" required>

            <label for="subject">Subject</label>
            <input type="text" id="subject" name="subject"
                   value="<?php echo htmlspecialchars($subject); ?>" required>

            <label for="message">Message</label>
            <textarea id="message" name="message" rows="6" required><?php echo htmlspecialchars($message); ?></textarea>

            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
</section>

<?php
mysqli_close($conn);
include "includes/footer.php";
?>