<?php
session_start();
require_once 'config.php';

$success_message = '';
$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;

    if (empty($subject) || empty($message)) {
        $error_message = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $conn->prepare("INSERT INTO feedback (user_id, subject, message) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $subject, $message]);
            $success_message = "Thank you for your feedback!";
            
            // Clear form data
            $subject = '';
            $message = '';
        } catch (Exception $e) {
            $error_message = "An error occurred. Please try again later.";
        }
    }
}

// Get recent feedback
try {
    $stmt = $conn->query("SELECT f.*, u.fullname as user_name 
                         FROM feedback f 
                         LEFT JOIN users u ON f.user_id = u.id 
                         ORDER BY f.created_at DESC 
                         LIMIT 10");
    $recent_feedback = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error_message = "Error fetching recent feedback.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback - Acadease</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .feedback-card {
            transition: transform 0.3s;
        }
        .feedback-card:hover {
            transform: translateY(-5px);
        }
        .feedback-icon {
            font-size: 2rem;
            color: #4e73df;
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
                        <a class="nav-link" href="videos.php">Videos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="feedback.php">Feedback</a>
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
        <div class="row">
            <!-- Feedback Form -->
            <div class="col-lg-6 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h2 class="card-title mb-4">Send Feedback</h2>
                        
                        <?php if ($success_message): ?>
                            <div class="alert alert-success"><?php echo $success_message; ?></div>
                        <?php endif; ?>
                        
                        <?php if ($error_message): ?>
                            <div class="alert alert-danger"><?php echo $error_message; ?></div>
                        <?php endif; ?>

                        <form method="POST" action="feedback.php">
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" 
                                       value="<?php echo htmlspecialchars($subject ?? ''); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required><?php echo htmlspecialchars($message ?? ''); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Send Feedback
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Recent Feedback -->
            <div class="col-lg-6">
                <h2 class="mb-4">Recent Feedback</h2>
                
                <?php if (empty($recent_feedback)): ?>
                    <div class="alert alert-info">
                        No feedback available yet. Be the first to share your thoughts!
                    </div>
                <?php else: ?>
                    <?php foreach ($recent_feedback as $feedback): ?>
                        <div class="card feedback-card mb-3">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h5 class="card-title mb-0"><?php echo htmlspecialchars($feedback['subject']); ?></h5>
                                    <small class="text-muted">
                                        <?php echo date('M d, Y', strtotime($feedback['created_at'])); ?>
                                    </small>
                                </div>
                                <p class="card-text"><?php echo htmlspecialchars($feedback['message']); ?></p>
                                <p class="text-muted mb-0">
                                    <small>
                                        By: <?php echo $feedback['user_name'] ? htmlspecialchars($feedback['user_name']) : 'Anonymous'; ?>
                                    </small>
                                </p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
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
