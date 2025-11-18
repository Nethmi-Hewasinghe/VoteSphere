<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help & Support</title>
    <link rel="stylesheet" href="Style/Help & Support.css">
    <script src="JS/Help & Support.js" defer></script>
</head>
    <header>
        <div class="nav">
            <div class="logo">
                <a href="#" id="logo">
                    <img src="Images/logo.jpg" alt="Logo"width="200"height="50">
                </a>
            </div>
            <ul class="menu">
                <li><a href="home.php">Home</a></li>
                <li><a href="">Voting</a></li>
                <li><a href="">Profile</a></li>
                <li><a href="Help.php">Help</a></li>
                <li><a href="" id="logoutBtn">Logout</a></li>
            </ul>

            <div class="profile">
                <img src="Images/blue.jpg" alt="Profile Icon" />
            </div>
        </div>
    </header>

<section class="main-section">
        <h2>How can we help you?</h2>
</section>
<br>

<div class="container">
    <div class="form-container">
        <h3>Leave your message</h3>
        <form action="insert_help.php" method="post">
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" placeholder="Your Name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Your Email" required>
            </div>
            <div class="form-group">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" placeholder="Subject" required>
            </div>
            <div class="form-group">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" placeholder="Message" required></textarea>
            </div>
            <button type="submit" class="btn">Send Message</button>
        </form>
    </div>
    
    <div class="contact-info">
        <h4>More details and information</h4>
        <div class="p1">
            <p>Have a question for us? Our friendly team is ready to provide answers and assistance.we were here to help!</p>
        </div>
        <div class="p2">
            <hr style="width:90%;"> <br>
            <p><strong>Have a question?</strong> <br> support@gmail.com</p>
        </div>
        <div class="social-media">
            <p>Social Media :</p>
            <a href="#"><img src="Images/facebook icon.png" alt="Facebook"></a>
            <a href="#"><img src="Images/telegram icon.png" alt="Telegram"></a>
            <a href="#"><img src="Images/youtube icon.png" alt="YouTube"></a>
        </div>
    </div>
</div>
  
  <section id="faq-section">
    <section class="faq">
            <h2>Frequently Asked Questions</h2>
            <p>Here are the most common questions asked by users about our online voting system:</p>
    
            <div class="faq-item">
                <button class="accordion">How do I register to vote online?</button>
                <div class="panel">
                    <p>To register just click the “Sign Up” button on its homepage after which you will be asked to input your email address, create a password and verify your identity. After verification process, you will then receive an e-mail of confirmation linking you to activate your account.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">Is my personal information secure?</button>
                <div class="panel">
                    <p>Yes, we don’t compromise on the security of your personal information. We use industry grade encryption and secure protocols. Our system is compliant with all data privacy regulations, and your information is expected to be used strictly for the voting process and will be kept confidential.</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">Can I change my vote after submitting it?</button>
                <div class="panel">
                    <p>Once a vote has been submitted it cannot be changed. Please ensure you review your selections before confirming your vote to make sure they are correct</p>
                </div>
            </div>

            <div class="faq-item">
                <button class="accordion">How do I know if my vote has been counted?</button>
                <div class="panel">
                    <p>Once you have voted, a message of confirmation will be displayed on the screen along with a confirmation email coming to you automatically. You can also login into your account to look at your voting history and ascertain that your vote was captured successfully.</p>
                 </div>
            </div>
    </section>
</section>

<footer>
        <p>Copyright © 2024 Website. All Rights Reserved.</p>
        <a href="Privacy & policy.html">Privacy Policy</a> | <a href="#">FAQ</a>
    </footer>    
</body>
</html>