<?php
// contact.php

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];

    // Here you could send the form data via email or store in a database.
    echo "<p>Thank you, $name. Your message has been sent.</p>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Doctor</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Contact Us</h1>
    </header>
    <main>
        <section class="contact-form">
            <h2>Send a Message</h2>
            <form action="contact.php" method="POST">
                <label for="name">Your Name:</label>
                <input type="text" name="name" required>

                <label for="email">Your Email:</label>
                <input type="email" name="email" required>

                <label for="message">Your Message:</label>
                <textarea name="message" required></textarea>

                <button type="submit">Send Message</button>
            </form>
        </section>
    </main>
    <footer>
        <p>&copy; 2025 Doctor's Portal. All Rights Reserved.</p>
    </footer>
</body>
</html>
