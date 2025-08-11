<?php
session_start();
require_once 'config.php';

// Get semester ID from URL parameter
$semester_id = isset($_GET['semester_id']) ? (int)$_GET['semester_id'] : 0;

try {
    // Get semester details
    $stmt = $conn->prepare("SELECT * FROM semesters WHERE id = ?");
    $stmt->execute([$semester_id]);
    $semester = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$semester) {
        throw new Exception("Semester not found");
    }

    // Get subjects for this semester
    $stmt = $conn->prepare("SELECT * FROM subjects WHERE semester_id = ? ORDER BY name");
    $stmt->execute([$semester_id]);
    $subjects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Subjects - Acadease</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .subject-card {
            transition: transform 0.3s;
            height: 100%;
        }
        .subject-card:hover {
            transform: translateY(-5px);
        }
        .subject-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.html">Acadease</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.php">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="semesters.php">Semesters</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="videos.php">Videos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="feedback.php">Feedback</a>
                    </li>
                </ul>
                <div class="d-flex">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="logout.php" class="btn btn-light me-2">Logout</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-light me-2">Login</a>
                        <a href="signup.php" class="btn btn-outline-light">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container my-5">
        <?php if (isset($error)): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php else: ?>
            <h1 class="mb-4"><?php echo htmlspecialchars($semester['semester_number']); ?> Semester Subjects</h1>
            <p class="lead mb-5"><?php echo htmlspecialchars($semester['description']); ?></p>

            <div class="row g-4">
                <?php foreach ($subjects as $subject): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card subject-card">
                            <div class="card-body text-center">
                                <div class="subject-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <h5 class="card-title"><?php echo htmlspecialchars($subject['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars($subject['description']); ?></p>
                                <div class="d-grid gap-2">
                                    <a href="notes.php?subject_id=<?php echo $subject['id']; ?>" class="btn btn-primary">
                                        <i class="fas fa-file-alt me-2"></i>View Notes
                                    </a>
                                    <a href="model_papers.php?subject_id=<?php echo $subject['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-file-pdf me-2"></i>Model Papers
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h5>Acadease</h5>
                    <p>Your one-stop solution for educational resources.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Contact Us</h5>
                    <p>Email: info@acadease.com<br>Phone: +1 234 567 890</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 