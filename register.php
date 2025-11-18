<!DOCTYPE html>
<html>

    <head>
        
        <!--link home.css-->

        <link rel="stylesheet" href="style/home.css">
        <link rel="stylesheet" href="style/navibar.css">         
        <link rel="stylesheet" href="style/button.css">
        <link rel="stylesheet" href="style/register.css">
    



        <!--title-->

        <title>
            VoteSphere | Home Page
        </title>




    </head>


    <body>

        <!--section 1-->


            <!--Navigation Bar-->

            <div class="topnav">
                <a  id="logo1" href=""><img src = "images/voteshpere.jpg" style="height: 40px;" ></a>
                <a class="active" href="home.php">Home</a>
                <a  href="gg.php">Vote</a>
                <a  href="Help.php">Help</a>
                <a  href="user.php">Profile</a>
                <a  href="log.php">Login</a>
                <a class="split" id="userID1" href="user.php"><img src="images/user.jpg" style="height: 20px;" ></a>
                <a class="split" href="log.php">Login</a>
                <a class="split" href="register.php">Sign in</a>
            </div>

            <!--Header image-->

            <img src ="images/key.jpg" style="width: 100%">
            <section class="back">
            <div class="wrapper">
                <form method="post" action="database/store_user.php" id="registration-form" onsubmit="return validateForm()">
                    <h1>Create Your Account</h1>

                    <div class="input-box">
                        <label for="FirstName">First Name</label>
                        <input type="text" id="FirstName" name="First_Name" placeholder="First Name" required>
                        
                    </div>

                    <div class="input-box">
                        <label for="LastName">Last Name</label>
                        <input type="text" id="LastName" name="Last_Name" placeholder="Last Name" required>
                        
                    </div>

                    <div class="input-box">
                        <label for="Email">Email</label>
                        <input type="email" id="Email" name="Email" placeholder="Email" required>
                        <i class='bx bxs-envelope'></i>
                    </div>

                    <div class="input-box">
                        <label for="PhoneNumber">Phone Number</label>
                        <input type="tel" id="PhoneNumber" name="Phone_Number" placeholder="Phone Number" required>
                        <i class='bx bxs-phone'></i>
                    </div>

                    <div class="input-box">
                        <label for="NewPassword">Password</label>
                        <input type="password" id="NewPassword" name="New_Password" placeholder="New Password" required>
                        <i class='bx bxs-lock-alt'></i>
                    </div>

                    <div class="input-box">
                        <label for="ConfirmPassword">Confirm Password</label>
                        <input type="password" id="ConfirmPassword" name="Confirm_Password" placeholder="Confirm Password" required>
                        <i class='bx bxs-lock-alt'></i>
                    </div>

                    <center>
                        <button type="submit" class="btn">Create New Account</button>
                    </center>

                    <div class="register-link">
                        <p>Already have an account? <a href="log.php">Log in</a></p>
                    </div>
                </form>
            </div>
            </section>
        <br><br>
            


       
    </body>
     <!-- Footer -->
     <center>
        <footer>
            <p>Copyright &copy; 2024 Website. All rights reserved.</p>
        </footer>
    </center>
</html>


