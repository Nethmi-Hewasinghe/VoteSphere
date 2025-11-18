<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoteSphere | Login Page</title>
    
    <!-- CSS Files -->
    <link rel="stylesheet" href="style/home.css">
    <link rel="stylesheet" href="style/navibar.css">        
    <link rel="stylesheet" href="style/text.css"> 
    <link rel="stylesheet" href="style/button.css">
    <link rel="stylesheet" href="style/form.css">
    <link rel="stylesheet" href="style/navibar2.css">
    <link rel="stylesheet" href="style/table.css">
    <link rel="stylesheet" href="style/userprof.css">
    <link rel="stylesheet" href="style/log.css">
</head>

<body>

    <!-- Navigation Bar -->
    <div class="topnav">
        <a id="logo1" href="#"><img src="images/voteshpere.jpg" style="height: 40px;" alt="VoteSphere Logo"></a>
        <a class="active" href="home.php">Home</a>
        <a href="gg.php">Vote</a>
        <a href="help.php">Help</a>
        <a href="user.php">Profile</a>
        <a href="log.php">Login</a>
        <a class="split" id="userID1" href="user.php"><img src="images/user.jpg" style="height: 20px;" alt="User Icon"></a>
        <a class="split" href="log.php">Login</a>
        <a class="split" href="register.php">Sign up</a>
    </div>

    <!-- Header Image -->
    <img src="images/key.jpg" style="width: 100%" alt="Key Image">

    <!-- Login Section -->
    <div class="logintext" style="margin-top:50px">
        <h3 class="login-text11">LOGIN TO OUR SYSTEM</h3>
    </div>

    <div class="container">
        <div class="login-container" style="margin-top:50px">
            <div class="login-box">
                <img src="images/sing3.jpg" alt="Login Image" class="login-image">
                <p class="login-text">WELCOME BACK <br>PLEASE LOGIN<br>TO CONTINUE</p>
                <form action="database/login.php" method="post" class="login-form">
                    <h2 class="login-text2">LOGIN HERE</h2>
                    <input type="email" placeholder="Email" class="login-input" name="email" required>
                    <input type="password" placeholder="Password" class="login-input" name="password" required>
                    <div class="button-container">
                        <button type="submit" class="login-button">LOGIN</button>
                        <button type="button" id="buttonlogin" class="signup-button" onclick="window.location.href='register.php'">SIGN UP</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <center>
        <footer>
            <p>Copyright &copy; 2024 Website. All rights reserved.</p>
        </footer>
    </center>

</body>
</html>
