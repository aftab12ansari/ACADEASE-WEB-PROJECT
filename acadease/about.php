<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="About Acadease - Your educational platform">
    <title>About Us - Acadease</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* Inline styles remain the same */
        .about-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
        }

        .about-section {
            background: var(--card-background);
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .about-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .about-header h2 {
            color: var(--primary-color);
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        .mission-vision {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        .mission-box, .vision-box {
            background: rgba(255, 255, 255, 0.1);
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .mission-box h3, .vision-box h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }

        .team-section {
            text-align: center;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }

        .team-member {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .team-member:hover {
            transform: translateY(-5px);
        }

        .team-member img {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin-bottom: 15px;
        }

        .team-member h4 {
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .team-member p {
            color: var(--text-color);
            font-size: 0.9rem;
        }

        .contact-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .contact-item {
            text-align: center;
            padding: 20px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
        }

        .contact-item i {
            font-size: 2rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }
    </style>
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
                    <li><a href="about.php" aria-current="page"><i class="fas fa-info-circle"></i> About us</a></li>
                    <li><a href="#"><i class="fas fa-file-alt"></i> Notes</a></li>
                    <li><a href="admin_login.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                </ul>
                <ul class="auth-links">
                    <li><a href="LOGIN_PAGE.php" class="btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="SIGN_UP.php" class="btn signup-btn"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="about-container">
        <section class="about-section">
            <div class="about-header">
                <h2>About Acadease</h2>
                <p>Empowering students with quality educational resources</p>
            </div>

            <div class="mission-vision">
                <div class="mission-box">
                    <h3><i class="fas fa-bullseye"></i> Our Mission</h3>
                    <p>To provide accessible, high-quality educational resources to students across various disciplines, fostering academic excellence and professional growth.</p>
                </div>
                <div class="vision-box">
                    <h3><i class="fas fa-eye"></i> Our Vision</h3>
                    <p>To become the leading educational platform that bridges the gap between students and quality learning materials, making education more accessible and effective.</p>
                </div>
            </div>

            <div class="team-section">
                <h3>Our Team</h3>
                <div class="team-grid">
                    <div class="team-member">
                        <img src="https://via.placeholder.com/150" alt="Md. Aftab Ansari">
                        <h4>Md. Aftab Ansari</h4>
                        <p>Project Lead & Backend Developer</p>
                    </div>
                    <div class="team-member">
                        <img src="https://via.placeholder.com/150" alt="Dhananjay Kumar">
                        <h4>Dhananjay Kumar</h4>
                        <p>Full Stack Developer</p>
                    </div>
                    <div class="team-member">
                        <img src="https://via.placeholder.com/150" alt="Nandani Kumari">
                        <h4>Nandani Kumari</h4>
                        <p>Content Manager</p>
                    </div>
                    <div class="team-member">
                        <img src="https://via.placeholder.com/150" alt="Muskan Kumari">
                        <h4>Muskan Kumari</h4>
                        <p>UI/UX Designer</p>
                    </div>
                </div>
            </div>

            <div class="contact-info">
                <div class="contact-item">
                    <i class="fas fa-envelope"></i>
                    <h4>Email</h4>
                    <p>Acadease@gmail.com</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-phone"></i>
                    <h4>Phone</h4>
                    <p>9939232946</p>
                </div>
                <div class="contact-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <h4>Address</h4>
                    <p>Jharkhand Rai University, Jharkhand</p>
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
                <a href="#"><i class="fab fa-facebook"></i></a>
                <a href="#"><i class="fab fa-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
            </div>
            <p class="copyright">&copy; <?php echo date("Y"); ?> ZRXGuru. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
