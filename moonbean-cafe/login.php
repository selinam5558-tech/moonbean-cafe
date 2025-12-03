<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - The Moonbean Café</title>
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
            <div class="form-container">
                <h1>Login</h1>
                
                <?php if(isset($_GET['registered'])): ?>
                    <div class="alert success">Registration successful! Please login.</div>
                <?php endif; ?>
                
                <?php if(isset($_GET['error'])): ?>
                    <div class="alert error">Invalid username or password!</div>
                <?php endif; ?>

                <form action="process_login.php" method="POST">
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="password" name="password" required>
                    </div>
                    
                    <button type="submit" class="btn">Login</button>
                </form>
                
                <p style="text-align: center; margin-top: 20px;">
                    Don't have an account? <a href="register.php">Register here</a>
                </p>
                
                <p style="text-align: center; margin-top: 10px; font-size: 0.9em; color: #666;">
                    Test login: username: <strong>admin</strong> | password: <strong>password</strong>
                </p>
            </div>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 The Moonbean Café. All rights reserved.</p>
    </footer>
</body>
</html>