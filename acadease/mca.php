<?php
// mca.php — MCA Study Materials Page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - MCA Study Materials">
    <title>Acadease - MCA</title>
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
                    <li><a href="LOGIN_PAGE.php" class="btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="SIGN_UP.php" class="btn signup-btn"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="branch-header">
            <div class="branch-container">
                <h2>Master of Computer Applications</h2>
                <p class="branch-description">Comprehensive study materials for MCA students</p>
            </div>
        </section>

        <section class="semester-selection">
            <div class="semester-container">
                <h2>Select Semester</h2>
                <div class="semester-grid">
                    <a href="semesters/mca_sem1.php" class="semester-card">
                        <div class="semester-icon">
                            <i class="fas fa-1"></i>
                        </div>
                        <h3>Semester 1</h3>
                        <p>View Semester 1 Subjects</p>
                        <div class="semester-hover">
                            <span>7 Subjects</span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="semesters/mca_sem2.php" class="semester-card">
                        <div class="semester-icon">
                            <i class="fas fa-2"></i>
                        </div>
                        <h3>Semester 2</h3>
                        <p>View Semester 2 Subjects</p>
                        <div class="semester-hover">
                            <span>7 Subjects</span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="semesters/mca_sem3.php" class="semester-card">
                        <div class="semester-icon">
                            <i class="fas fa-3"></i>
                        </div>
                        <h3>Semester 3</h3>
                        <p>View Semester 3 Subjects</p>
                        <div class="semester-hover">
                            <span>4 Subjects</span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
                    <a href="semesters/mca_sem4.php" class="semester-card">
                        <div class="semester-icon">
                            <i class="fas fa-4"></i>
                        </div>
                        <h3>Semester 4</h3>
                        <p>View Semester 4 Subjects</p>
                        <div class="semester-hover">
                            <span>2 Subjects</span>
                            <i class="fas fa-arrow-right"></i>
                        </div>
                    </a>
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
            <p class="copyright">&copy; 2025 ZRXGuru. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
