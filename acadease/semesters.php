<?php
session_start();
require_once 'config.php';

// Get all semesters and their subjects
try {
    $stmt = $pdo->query("SELECT * FROM semesters ORDER BY semester_number");
    $semesters = $stmt->fetchAll();
} catch (PDOException $e) {
    $error = "Error fetching semesters";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Acadease - Browse Semesters and Subjects">
    <title>Semesters - Acadease</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .semesters-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .semester-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .semester-header {
            background: #4e73df;
            color: white;
            padding: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .semester-header h2 {
            margin: 0;
            font-size: 1.5rem;
        }

        .semester-content {
            padding: 1.5rem;
        }

        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 1rem;
        }

        .subject-card {
            background: #f8f9fc;
            border-radius: 8px;
            padding: 1rem;
            transition: transform 0.2s;
        }

        .subject-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .subject-card h3 {
            color: #2e59d9;
            margin: 0 0 0.5rem 0;
        }

        .subject-card p {
            color: #666;
            margin: 0;
            font-size: 0.9rem;
        }

        .subject-links {
            margin-top: 1rem;
            display: flex;
            gap: 1rem;
        }

        .subject-links a {
            color: #4e73df;
            text-decoration: none;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .subject-links a:hover {
            color: #2e59d9;
        }

        .no-subjects {
            text-align: center;
            padding: 2rem;
            color: #666;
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
                    <li><a href="semesters.php" aria-current="page"><i class="fas fa-book"></i> Semesters</a></li>
                </ul>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <ul class="auth-links">
                        <li><a href="logout.php" class="btn logout-btn"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                <?php else: ?>
                    <ul class="auth-links">
                        <li><a href="login.php" class="btn login-btn"><i class="fas fa-sign-in-alt"></i> Login</a></li>
                        <li><a href="signup.php" class="btn signup-btn"><i class="fas fa-user-plus"></i> Sign Up</a></li>
                    </ul>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>
        <section class="semesters-container">
            <h1>Browse by Semester</h1>
            
            <?php if (isset($error)): ?>
                <div class="error-message"><?php echo $error; ?></div>
            <?php endif; ?>

            <?php if (empty($semesters)): ?>
                <div class="no-subjects">
                    <i class="fas fa-book-open fa-3x"></i>
                    <h2>No Semesters Available</h2>
                    <p>Check back later for updated content.</p>
                </div>
            <?php else: ?>
                <?php foreach ($semesters as $semester): ?>
                    <div class="semester-card">
                        <div class="semester-header">
                            <h2>Semester <?php echo htmlspecialchars($semester['semester_number']); ?></h2>
                            <span class="semester-duration"><?php echo htmlspecialchars($semester['duration']); ?></span>
                        </div>
                        <div class="semester-content">
                            <div class="subjects-grid">
                                <?php
                                // Get subjects for this semester
                                $stmt = $pdo->prepare("SELECT * FROM subjects WHERE semester_id = ?");
                                $stmt->execute([$semester['id']]);
                                $subjects = $stmt->fetchAll();

                                if (empty($subjects)): ?>
                                    <div class="no-subjects">
                                        <p>No subjects available for this semester.</p>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($subjects as $subject): ?>
                                        <div class="subject-card">
                                            <h3><?php echo htmlspecialchars($subject['name']); ?></h3>
                                            <p><?php echo htmlspecialchars($subject['description']); ?></p>
                                            <div class="subject-links">
                                                <a href="notes.php?subject=<?php echo urlencode($subject['id']); ?>">
                                                    <i class="fas fa-book"></i> Notes
                                                </a>
                                                <a href="model_papers.php?subject=<?php echo urlencode($subject['id']); ?>">
                                                    <i class="fas fa-file-alt"></i> Model Papers
                                                </a>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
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