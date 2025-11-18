<?php
session_start();

// Check if user is logged in, if not redirect to log.php
if (!isset($_SESSION['email'])) {
    header("Location: log.php");
    exit();
}

// No need to include database connection as we are using session data
// Fetch user data from the session variables
$fName = $_SESSION['first_name'];
$lName = $_SESSION['last_name'];
$vEmail = $_SESSION['email'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>VoteSphere | User Profile</title>
    <link rel="stylesheet" href="style/home.css">
    <link rel="stylesheet" href="style/userprof.css">
    <link rel="stylesheet" href="style/homepage.css">
        <link rel="stylesheet" href="style/navibar.css">        
        <link rel="stylesheet" href="style/text.css"> 
        <link rel="stylesheet" href="style/button.css">
        <link rel="stylesheet" href="style/form.css">
        <link rel="stylesheet" href="style/navibar2.css">
        <link rel="stylesheet" href="style/table.css">
        <link rel="stylesheet" href="style/userprof.css">
</head>
<body>

    <!-- Navigation Bar -->
    <div class="topnav">
        <a class="active" href="home.php">Home</a>
    </div>

    <main class="container">
        <!-- Display user details -->
        <h1 class='welcome-message'>WELCOME BACK, <?php echo $fName . " " . $lName; ?></h1>
        <h2 class='user-details'>USER DETAILS</h2>
        <div class='user-info' style="color:white;">
            <p style="color:white;">Email: <?php echo $vEmail; ?></p>
            <p style="color:white;">First Name: <?php echo $fName; ?></p>
            <p style="color:white;">Last Name: <?php echo $lName; ?></p>
        </div>

        <!-- Edit User Details Section -->
        <section class='sec1'>
            <p>If you want to edit your details</p>
            <form action='edit_profile.php' method='POST'>
                <input type='submit' class='button-sub' value='Edit User Details'>
            </form>
        </section>

        <!-- Delete User Section -->
        <section class='sec1'>
            <p>If you want to delete your details</p>
            <form action='database/delete_profile.php' method='POST'>
                <input type='submit' class='button-sub' value='Delete User'>
            </form>
        </section>
    </main>

    <!-- Footer -->
    <center>
        <footer>
            <p>Copyright &copy; 2024 Website. All rights reserved.</p>
        </footer>
    </center>
</body>
</html>
