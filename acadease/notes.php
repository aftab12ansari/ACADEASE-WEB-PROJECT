<?php
// Start the PHP session if needed (for user login, etc.)
session_start();
require_once 'config.php';

// Get subject ID from URL parameter
$subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 0;

try {
    if ($subject_id > 0) {
        // Get subject details
        $stmt = $conn->prepare("SELECT s.*, sem.semester_number 
                               FROM subjects s 
                               JOIN semesters sem ON s.semester_id = sem.id 
                               WHERE s.id = ?");
        $stmt->execute([$subject_id]);
        $subject = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$subject) {
            throw new Exception("Subject not found");
        }

        // Get notes for this subject
        $stmt = $conn->prepare("SELECT n.*, a.username as uploaded_by_name 
                               FROM notes n 
                               LEFT JOIN admins a ON n.uploaded_by = a.id 
                               WHERE n.subject_id = ? 
                               ORDER BY n.created_at DESC");
        $stmt->execute([$subject_id]);
        $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Get all notes with subject and semester info
        $stmt = $conn->query("SELECT n.*, s.name as subject_name, 
                             sem.semester_number, a.username as uploaded_by_name 
                             FROM notes n 
                             JOIN subjects s ON n.subject_id = s.id 
                             JOIN semesters sem ON s.semester_id = sem.id 
                             LEFT JOIN admins a ON n.uploaded_by = a.id 
                             ORDER BY sem.semester_number, s.name, n.created_at DESC");
        $notes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - Access study materials and notes">
    <title>Acadease - Study Notes</title>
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
                    <li><a href="notes.php" aria-current="page"><i class="fas fa-file-alt"></i> Notes</a></li>
                    <li><a href="admin_login.php"><i class="fas fa-user-shield"></i> Admin</a></li>
                </ul>
                <ul class="auth-links">
                    <li><a href="login.php" class="btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                    <li><a href="signup.php" class="btn signup-btn"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <section class="branch-selection">
            <div class="branch-container">
                <h2>Available Branches</h2>
                <div class="branch-grid">
                    <a href="btech_cs.php" class="branch-card">
                        <h3>BTECH CS</h3>
                        <p>Computer Science Engineering</p>
                    </a>
                    <a href="btech_mie.php" class="branch-card">
                        <h3>BTECH MIE</h3>
                        <p>Mining Engineering</p>
                    </a>
                    <a href="mca.php" class="branch-card">
                        <h3>MCA</h3>
                        <p>Master of Computer Applications</p>
                    </a>
                    <a href="mba.php" class="branch-card">
                        <h3>MBA</h3>
                        <p>Master of Business Administration</p>
                    </a>
                    <a href="bpharma.php" class="branch-card">
                        <h3>B-Pharma</h3>
                        <p>Bachelor of Pharmacy</p>
                    </a>
                    <a href="bca.php" class="branch-card">
                        <h3>BCA</h3>
                        <p>Bachelor of Computer Applications</p>
                    </a>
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
