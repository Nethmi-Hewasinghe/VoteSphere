<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: log.php");
    exit();
}

// Include database connection
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $fName = mysqli_real_escape_string($conn, $_POST['first_name']);
    $lName = mysqli_real_escape_string($conn, $_POST['last_name']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $email = $_SESSION['email']; // Email is fetched from session, and not from form

    // Update the user's data in the database
    $sql = "UPDATE customers SET first_name='$fName', last_name='$lName', phone_number='$phone' WHERE email='$email'";

    if (mysqli_query($conn, $sql)) {
        // Update session data to reflect changes
        $_SESSION['first_name'] = $fName;
        $_SESSION['last_name'] = $lName;

        echo "<script>
                alert('Profile updated successfully.');
                window.location.href = '../user.php';
              </script>";

        exit();
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    // Redirect to the profile page if this page is accessed directly
    header("Location:../ user.php");
    exit();
}

mysqli_close($conn);
?>
