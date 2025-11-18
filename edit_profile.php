<?php
session_start();

// Check if the user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: log.php");
    exit();
}

// Include database connection
include 'database/config.php';

// Fetch user details from the database using the session email
$vEmail = $_SESSION['email'];
$sql = "SELECT * FROM customers WHERE email='$vEmail'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 1) {
    // Fetch user data
    $row = mysqli_fetch_assoc($result);
    $fName = $row['first_name'];
    $lName = $row['last_name'];
    $phone = $row['phone_number'];
} else {
    echo "User not found.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>VoteSphere | Edit Profile</title>
    <link rel="stylesheet" href="style/edit_profile.css">

</head>
<body>

    

    <main class="container">
        <!-- Edit Profile Form -->
        <h2>Edit Your Details</h2>
        <form action="database/update_profile.php" method="POST">
            <label for="first_name">First Name:</label>
            <input type="text" name="first_name" value="<?php echo $fName; ?>" required>

            <label for="last_name">Last Name:</label>
            <input type="text" name="last_name" value="<?php echo $lName; ?>" required>

            <label for="email">Email (cannot be changed):</label>
            <input type="email" name="email" value="<?php echo $vEmail; ?>" readonly>

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" value="<?php echo $phone; ?>" required>

            <input type="submit" value="Update Profile">
        </form>
    </main>

    <!-- Footer -->
    <center>
        <footer>
            <p>Copyright &copy; 2024 Website. All rights reserved.</p>
        </footer>
    </center>

</body>
</html>
