<?php
session_start();
require_once 'config.php';

// Check if user is admin
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header("Location: admin_login.php");
    exit();
}

// Get statistics
try {
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $notesCount = $pdo->query("SELECT COUNT(*) FROM notes")->fetchColumn();
    $feedbackCount = $pdo->query("SELECT COUNT(*) FROM feedback")->fetchColumn();
} catch (PDOException $e) {
    $error = "Error fetching statistics";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - Admin Dashboard">
    <title>Admin Dashboard - Acadease</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --card-background: #1e1e2f;
            --primary-color: #4e73df;
            --secondary-color: #2e59d9;
            --text-color: #ffffff;
        }

        body {
            background: #121212;
            color: var(--text-color);
            font-family: Arial, sans-serif;
        }

        .admin-dashboard {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .upload-section {
            background: var(--card-background);
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .upload-form {
            display: grid;
            gap: 20px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--text-color);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
        }

        .upload-btn {
            background: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-2px);
        }

        .uploaded-files {
            background: var(--card-background);
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .file-list {
            list-style: none;
            padding: 0;
        }

        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .file-actions {
            display: flex;
            gap: 10px;
        }

        .action-btn {
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .delete-btn {
            background: #ff4444;
            color: white;
        }

        .edit-btn {
            background: var(--primary-color);
            color: white;
        }

        .logout-btn {
            background: #ff4444;
            color: white;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: #cc0000;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: #2c2c3e;
        }

        .web-name {
            font-size: 1.5rem;
            color: var(--text-color);
        }

        .alert {
            padding: 10px 20px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .alert-success {
            background: #2ecc71;
            color: white;
        }

        .alert-error {
            background: #e74c3c;
            color: white;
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
                    <li><a href="admin_dashboard.php" aria-current="page"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                    <li><a href="admin_users.php"><i class="fas fa-users"></i> Users</a></li>
                    <li><a href="admin_content.php"><i class="fas fa-file-alt"></i> Content</a></li>
                </ul>
                <ul class="auth-links">
                    <li><a href="logout.php" class="btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="admin-dashboard">
            <div class="dashboard-header">
                <h2>Welcome, <?php echo sanitize($_SESSION['admin_username']); ?></h2>
            </div>

            <div class="dashboard-stats">
                <div class="stat-card">
                    <i class="fas fa-users"></i>
                    <h3>Total Users</h3>
                    <p><?php echo $userCount ?? 0; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-file-alt"></i>
                    <h3>Total Notes</h3>
                    <p><?php echo $notesCount ?? 0; ?></p>
                </div>
                <div class="stat-card">
                    <i class="fas fa-comments"></i>
                    <h3>Total Feedback</h3>
                    <p><?php echo $feedbackCount ?? 0; ?></p>
                </div>
            </div>

            <div class="dashboard-actions">
                <div class="action-card">
                    <h3>Quick Actions</h3>
                    <ul>
                        <li><a href="admin_add_note.php"><i class="fas fa-plus"></i> Add New Note</a></li>
                        <li><a href="admin_users.php"><i class="fas fa-user-cog"></i> Manage Users</a></li>
                        <li><a href="admin_feedback.php"><i class="fas fa-comment-alt"></i> View Feedback</a></li>
                        <li><a href="admin_settings.php"><i class="fas fa-cog"></i> Settings</a></li>
                    </ul>
                </div>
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
