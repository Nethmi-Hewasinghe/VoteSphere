<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voting Page</title>
    <link rel="stylesheet" href="style/gg.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="nav">
            <div class="logo">
                <img src="images/black.png" alt="Logo" width="200" height="50" />
            </div>
            <ul class="menu">
                <li><a href="home.php">Home</a></li>
                <li><a href="#">Voting</a></li>
                <li><a href="#">Profile</a></li>
                <li><a href="#">Help</a></li>
                <li><a href="#">Logout</a></li>
            </ul>
            <div class="profile">
                <img src="images/blue.jpg" alt="Profile Icon" />
            </div>
        </div>
    </header>

    <!-- Header Image -->
    <img src="images/heder.png" style="width:100%;" alt="Header Image">

    <!-- Instructions Section -->
    <section class="instructions">
        <h2>Instructions</h2>
        <h3>Eligibility:</h3>
        <p>To be part of this election, you have to be a registered voter of [Your Organization].</p>
        <h3>Voting Process:</h3>
        <ul>
            <li>Choose your preferred candidates for each category.</li>
            <li>Make sure to review all selections in the "Review Section."</li>
            <li>Votes cannot be changed once submitted.</li>
        </ul>
        <h3>Security:</h3>
        <p>All votes are secret and securely aggregated. Each member can vote only once.</p>
        <h3>Deadlines:</h3>
        <ul>
            <li>Voting Opens: [2024-08-03]</li>
            <li>Voting Closes: [2024-08-31]</li>
            <li>Results Announcement: October 20th via email.</li>
        </ul>
    </section>

    <!-- Voting Section -->
    <section class="reality-shows">
        <h3 class="section-title" style="text-align: center; font-size: 40px;"><ins>Reality Shows Voting</ins></h3>
        
        <div class="show-container">
            <!-- Show 1: Best Male Solo Singer -->
            <div class="show-card">
                <img src="images/male.jpeg" alt="Best Male Solo Singer">
                <h2>Best Male Solo Singer</h2>
                <p>Description: The best male vocal solo performance of the year.</p>
                <form action="add_vote.php" method="GET">
                    <input type="hidden" name="category" value="Best Male Solo Singer">
                    <button type="submit" class="vote-button">Add Vote</button>
                </form>
            </div>

            <!-- Show 2: Best Female Solo Singer -->
            <div class="show-card">
                <img src="images/female.jpg" alt="Best Female Solo Singer">
                <h2>Best Female Solo Singer</h2>
                <p>Description: The best female vocal solo performance of the year.</p>
                <form action="add_vote.php" method="GET">
                    <input type="hidden" name="category" value="Best Female Solo Singer">
                    <button type="submit" class="vote-button">Add Vote</button>
                </form>
            </div>

            <!-- Show 3: Best Live Performance -->
            <div class="show-card">
                <img src="images/shakira.jpg" alt="Best Live Performance">
                <h2>Best Live Performance</h2>
                <p>Description: The best live musical performance of the year.</p>
                <form action="add_vote.php" method="GET">
                    <input type="hidden" name="category" value="Best Live Performance">
                    <button type="submit" class="vote-button">Add Vote</button>
                </form>
            </div>

            <!-- Show 4: Favourite Vocal Performance of the Year -->
            <div class="show-card">
                <img src="images/perf.jpeg" alt="Favourite Vocal Performance">
                <h2>Favourite Vocal Performance of the Year</h2>
                <p>Description: The most favorite vocal performance of the year voted by fans.</p>
                <form action="add_vote.php" method="GET">
                    <input type="hidden" name="category" value="Favourite Vocal Performance">
                    <button type="submit" class="vote-button">Add Vote</button>
                </form>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <p>Copyright © 2024 Website. All Rights Reserved.</p>
        <a href="#">Privacy Policy</a> | <a href="#">FAQ</a>
    </footer>
</body>
</html>
