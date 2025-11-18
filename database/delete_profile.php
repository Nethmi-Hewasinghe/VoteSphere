<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: log.php");
    exit();
}

// Include database connection
include 'config.php';

// Get the user's email from the session
$vEmail = $_SESSION['email'];

// Delete the user from the database
$sql = "DELETE FROM customers WHERE email='$vEmail'";

if (mysqli_query($conn, $sql)) {
    // If the user is successfully deleted, log the user out by destroying the session
    session_unset(); // Unset all session variables
    session_destroy(); // Destroy the session

    echo "<script>
                alert('Profile Deleted successfully.');
                window.location.href = '../home.php';
              </script>";
    exit();
} else {
    echo "Error deleting user: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
