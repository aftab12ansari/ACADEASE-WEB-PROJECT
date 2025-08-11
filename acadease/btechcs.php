<?php
// Start a session if needed
// session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - BTECH CS Study Materials">
    <title>Acadease - BTECH CS</title>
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
                    <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="#"><i class="fas fa-info-circle"></i> About us</a></li>
                    <li><a href="notes.php"><i class="fas fa-file-alt"></i> Notes</a></li>
                    <li><a href="admin_login.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                </ul>
                <ul class="auth-links">
                    <li><a href="login_page.php" class="btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="sign_up.php" class="btn signup-btn"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="branch-header">
            <div class="branch-container">
                <h2>BTECH Computer Science Engineering</h2>
                <p class="branch-description">Comprehensive study materials for Computer Science Engineering students</p>
            </div>
        </section>

        <section class="semester-selection">
            <div class="semester-container">
                <h2>Select Semester</h2>
                <div class="semester-grid">
                    <?php
                    for ($i = 1; $i <= 8; $i++) {
                        echo '
                        <a href="semesters/semester' . $i . '.php" class="semester-card">
                            <i class="fas fa-' . $i . '"></i>
                            <h3>Semester ' . $i . '</h3>
                        </a>';
                    }
                    ?>
                </div>
            </div>
        </section>

        <section class="study-materials">
            <div class="materials-container">
                <h2>Study Materials</h2>
                <div class="materials-grid">
                    <div class="material-card">
                        <i class="fas fa-book"></i>
                        <h3>Subject Notes</h3>
                        <p>Access comprehensive study materials for all subjects</p>
                        <a href="#" class="btn">View Notes</a>
                    </div>
                    <div class="material-card">
                        <i class="fas fa-file-alt"></i>
                        <h3>Previous Papers</h3>
                        <p>Practice with previous year question papers</p>
                        <a href="#" class="btn">View Papers</a>
                    </div>
                    <div class="material-card">
                        <i class="fas fa-video"></i>
                        <h3>Video Lectures</h3>
                        <p>Learn from expert educators</p>
                        <a href="#" class="btn">Watch Videos</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-content">
            <div class="footer-links">
                <a href="#"><i class="fas fa-book"></i> Notes</a>
                <a href="feedback.php"><i class="fas fa-comment-alt"></i> Feedback</a>
                <a href="#"><i class="fas fa-file-alt"></i> Model Papers</a>
                <a href="#"><i class="fas fa-list"></i> Subjects</a>
                <a href="https://www.youtube.com/@zrxstudy" target="_blank" rel="noopener noreferrer">
                    <i class="fab fa-youtube"></i> YouTube
                </a>
            </div>
            <div class="social-links">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="copyright">
                &copy; <?php echo date("Y"); ?> ZRXGuru. All rights reserved.
            </p>
        </div>
    </footer>
</body>
</html>
