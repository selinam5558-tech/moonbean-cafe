<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - The Moonbean Café</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">The Moonbean Café</h1>
            <ul class="nav-menu">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="services.php">Services</a></li>
                <li><a href="gallery.php">Gallery</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="login.php">Login</a></li>
            </ul>
        </div>
    </nav>

    <div class="page-content">
        <div class="container">
            <h1>Contact Us</h1>
            
            <?php if(isset($_GET['success'])): ?>
                <div class="alert success">Message sent successfully! We'll respond soon.</div>
            <?php endif; ?>

            <form id="contactForm" action="process_contact.php" method="POST">
                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Email:</label>
                    <input type="email" name="email" required>
                </div>
                
                <div class="form-group">
                    <label>Subject:</label>
                    <input type="text" name="subject" required>
                </div>
                
                <div class="form-group">
                    <label>Message:</label>
                    <textarea name="message" rows="5" required></textarea>
                </div>
                
                <button type="submit" class="btn">Send Message</button>
            </form>

            <div style="margin-top: 40px;">
                <h3>Visit Us</h3>
                <p>📍 True Blue, St. George's</p>
                <p>📞 (555) 123-4567</p>
                <p>📧 info@Themoonbeancafe.com</p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 The Moonbean Café. All rights reserved.</p>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>