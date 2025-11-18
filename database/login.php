<?php
session_start(); // Start a session to store login information

include 'config.php'; // Include your database connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize form data
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // Check if the email exists in the database
    $sql = "SELECT * FROM customers WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows > 0) {
        // Fetch user data
        $user = $result->fetch_assoc();

        // Check if the user is an admin
        if ($email === 'admin@gmail.com' && $password === '12345678') {
            // Admin credentials are correct, redirect to admin page
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];

            // Redirect to the admin dashboard
            header("Location: ../admin.php");
            exit;
        }

        // Verify the password for normal users (assuming the password is hashed using password_hash())
        if (password_verify($password, $user['password'])) {
            // Password is correct, create session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['first_name'] = $user['first_name'];
            $_SESSION['last_name'] = $user['last_name'];

            // Redirect to profile page or homepage
            header("Location: ../home.php"); // Redirect to profile page or home
            exit;
        } else {
            // Incorrect password
            echo "<script>alert('Invalid password. Please try again.');</script>";
            echo "<script>window.location.href='../log.php';</script>";
        }
    } else {
        // No user found with that email
        echo "<script>alert('No account found with that email. Please register.');</script>";
        echo "<script>window.location.href='../log.php';</script>";
    }
} else {
    // If accessed directly, redirect to the login page
    header("Location: ../log.php");
    exit();
}
?>
