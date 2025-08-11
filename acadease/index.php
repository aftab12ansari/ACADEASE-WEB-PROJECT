<?php
// Start the PHP session or any setup code here if needed
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - Your one-stop platform for educational resources and study materials">
    <title>Acadease - Educational Resources Platform</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <div class="header-container">
            <h1 class="web-name">
                <i class="fas fa-graduation-cap"></i>
                ACADEASE
            </h1>
            <nav class="navbar" aria-label="Main navigation">
                <ul class="nav-links">
                    <li><a href="index.php" aria-current="page"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> About us</a></li>
                    <li><a href="notes.php"><i class="fas fa-file-alt"></i> Notes</a></li>
                    <li><a href="admin_login.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                </ul>
                <ul class="auth-links">
                    <li><a href="login.php" class="btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="signup.php" class="btn SIGNUP-btn"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="hero">
            <h2 class="welcome-text">Welcome to Acadease</h2>
            <p class="tagline">Your Gateway to Quality Education Resources</p>
            <div class="search-container">
                <div class="search-bar">
                    <input type="text" placeholder="Search subjects, notes, or materials..." aria-label="Search">
                    <button type="submit" aria-label="Search">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </section>

        <section class="features">
            <div class="feature-card">
                <a href="notes.php" class="feature-link">
                    <i class="fas fa-book-open"></i>
                    <h3>Comprehensive Notes</h3>
                    <p>Access well-organized study materials</p>
                </a>
            </div>
            <div class="feature-card">
                <a href="videos.php" class="feature-link">
                    <i class="fas fa-video"></i>
                    <h3>Video Lectures</h3>
                    <p>Learn from expert educators</p>
                </a>
            </div>
            <div class="feature-card">
                <a href="model_papers.php" class="feature-link">
                    <i class="fas fa-file-alt"></i>
                    <h3>Model Papers</h3>
                    <p>Practice with previous year papers</p>
                </a>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-links">
                <a href="notes.php"><i class="fas fa-book"></i> Notes</a>
                <a href="feedback.php"><i class="fas fa-comment-alt"></i> Feedback</a>
                <a href="model_papers.php"><i class="fas fa-file-alt"></i> Model Papers</a>
                <a href="subjects.php"><i class="fas fa-list"></i> Subjects</a>
                <a href="https://www.youtube.com/@zrxstudy" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-youtube"></i> YouTube
                </a>
            </div>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="copyright">&copy; 2025 ZRXGuru. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
