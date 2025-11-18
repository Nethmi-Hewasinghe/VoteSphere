<?php
// insert.php

include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and validate input
    $first_name = htmlspecialchars(trim($_POST['First_Name']));
    $last_name = htmlspecialchars(trim($_POST['Last_Name']));
    $email = htmlspecialchars(trim($_POST['Email']));
    $phone_number = htmlspecialchars(trim($_POST['Phone_Number']));
    $password = htmlspecialchars(trim($_POST['New_Password']));
    $confirm_password = htmlspecialchars(trim($_POST['Confirm_Password']));

    // Server-side validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if (!preg_match('/^[0-9]{10}$/', $phone_number)) {
        die("Invalid phone number. It must be a 10-digit number.");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters long.");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    // Password hashing for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO customers (first_name, last_name, email, phone_number, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $first_name, $last_name, $email, $phone_number, $hashed_password);

    // Execute the statement
    if ($stmt->execute()) {
        echo "<script>
            alert('User Registerd successfully!');
            window.location.href = '../log.php';
        </script>";
    } else {
        echo "<script>
            alert('User Not Registerd successfully!');
            window.location.href = '../register.php';
        </script>";
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
