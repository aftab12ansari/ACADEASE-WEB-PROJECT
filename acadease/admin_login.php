<?php
$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Dummy credentials for demo purposes
    $adminEmail = 'buntyhuh@gmail.com';
    $adminPassword = '123456';

    if ($email === $adminEmail && $password === $adminPassword) {
        header('Location: admin_dashboard.php');
        exit;
    } else {
        $loginError = 'Invalid email or password';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - Admin Login">
    <meta name="theme-color" content="#ff9900">
    <title>Admin Login - Acadease</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #ff9900;
            --secondary-color: #e67e22;
            --text-color: #ffffff;
        }
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #1c1c1c, #333);
            color: var(--text-color);
        }
        .admin-login-container {
            max-width: 400px;
            margin: 60px auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
        }
        .admin-login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .admin-login-header h2 {
            color: var(--primary-color);
            font-size: 2rem;
        }
        .admin-login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        .form-group {
            position: relative;
        }
        .form-group label {
            margin-bottom: 0.5rem;
            display: block;
        }
        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border-radius: 5px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
            font-size: 1rem;
        }
        .form-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px rgba(255, 153, 0, 0.3);
        }
        .toggle-password {
            position: absolute;
            top: 38px;
            right: 10px;
            cursor: pointer;
            color: #ccc;
        }
        .admin-login-btn {
            background-color: var(--primary-color);
            color: white;
            padding: 1rem;
            border: none;
            border-radius: 5px;
            font-size: 1.1rem;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        .admin-login-btn:hover {
            background-color: var(--secondary-color);
        }
        .error-message {
            color: #ff4444;
            background: rgba(255, 68, 68, 0.1);
            padding: 0.8rem;
            border-radius: 5px;
            text-align: center;
        }
        .back-to-home {
            margin-top: 1.5rem;
            text-align: center;
        }
        .back-to-home a {
            color: var(--text-color);
            text-decoration: none;
        }
        .back-to-home a:hover {
            color: var(--primary-color);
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
                    <li><a href="index.html"><i class="fas fa-home"></i> Home</a></li>
                    <li><a href="about.php"><i class="fas fa-info-circle"></i> About us</a></li>
                    <li><a href="notes.php"><i class="fas fa-file-alt"></i> Notes</a></li>
                    <li><a href="admin_login.php" aria-current="page"><i class="fas fa-user-shield"></i> Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="admin-login-section">
            <div class="admin-login-container">
                <h2>Admin Login</h2>
                <?php
                session_start();
                if(isset($_SESSION['error'])) {
                    echo '<div class="error-message">' . $_SESSION['error'] . '</div>';
                    unset($_SESSION['error']);
                }
                ?>
                <form action="process_admin_login.php" method="POST" class="admin-login-form">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>
                    <button type="submit" class="admin-login-btn">Login</button>
                </form>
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
