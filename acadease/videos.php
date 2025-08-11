<?php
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

        // Get videos for this subject
        $stmt = $conn->prepare("SELECT v.*, a.username as uploaded_by_name 
                               FROM videos v 
                               LEFT JOIN admins a ON v.uploaded_by = a.id 
                               WHERE v.subject_id = ? 
                               ORDER BY v.created_at DESC");
        $stmt->execute([$subject_id]);
        $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } else {
        // Get all videos with subject and semester info
        $stmt = $conn->query("SELECT v.*, s.name as subject_name, 
                             sem.semester_number, a.username as uploaded_by_name 
                             FROM videos v 
                             JOIN subjects s ON v.subject_id = s.id 
                             JOIN semesters sem ON s.semester_id = sem.id 
                             LEFT JOIN admins a ON v.uploaded_by = a.id 
                             ORDER BY sem.semester_number, s.name, v.created_at DESC");
        $videos = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
    <title>Video Lectures - Acadease</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .video-card {
            transition: transform 0.3s;
        }
        .video-card:hover {
            transform: translateY(-5px);
        }
        .video-thumbnail {
            position: relative;
            padding-top: 56.25%; /* 16:9 Aspect Ratio */
            background-color: #f8f9fa;
            border-radius: 8px;
            overflow: hidden;
        }
        .video-thumbnail img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            font-size: 3rem;
            color: white;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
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
                        <a class="nav-link" href="semesters.php">Semesters</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="videos.php">Videos</a>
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
            <?php if ($subject_id > 0): ?>
                <h1 class="mb-4">Video Lectures for <?php echo htmlspecialchars($subject['name']); ?></h1>
                <p class="lead mb-5">Semester <?php echo htmlspecialchars($subject['semester_number']); ?></p>
            <?php else: ?>
                <h1 class="mb-4">Video Lectures</h1>
                <p class="lead mb-5">Learn from our expert educators through video lectures.</p>
            <?php endif; ?>

            <?php if (empty($videos)): ?>
                <div class="alert alert-info">
                    No video lectures available for this subject yet. Check back later!
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($videos as $video): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card video-card h-100">
                                <div class="video-thumbnail">
                                    <img src="<?php echo htmlspecialchars($video['thumbnail_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($video['title']); ?>">
                                    <div class="play-button">
                                        <i class="fas fa-play-circle"></i>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($video['title']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars($video['description']); ?></p>
                                    <?php if ($subject_id == 0): ?>
                                        <p class="text-muted">
                                            <small>
                                                Semester <?php echo htmlspecialchars($video['semester_number']); ?> - 
                                                <?php echo htmlspecialchars($video['subject_name']); ?>
                                            </small>
                                        </p>
                                    <?php endif; ?>
                                    <p class="text-muted">
                                        <small>
                                            By: <?php echo htmlspecialchars($video['uploaded_by_name']); ?><br>
                                            Duration: <?php echo htmlspecialchars($video['duration']); ?>
                                        </small>
                                    </p>
                                    <a href="<?php echo htmlspecialchars($video['video_url']); ?>" 
                                       class="btn btn-primary w-100" target="_blank">
                                        <i class="fas fa-play me-2"></i>Watch Video
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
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