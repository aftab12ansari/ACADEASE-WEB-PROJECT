<?php
// Simulated student data (replace with database queries)
$studentName = "John Doe";
$studentID = "2023001";
$studentBranch = "Computer Science";
$studentEmail = "john.doe@example.com";
$studentPhone = "+1 234 567 8900";
$coursesCount = 5;

// Simulated recently viewed PDFs
$recentPdfs = [
    ['title' => 'Data Structures Notes', 'time' => '2 hours ago'],
    ['title' => 'Operating Systems Syllabus', 'time' => '5 hours ago'],
    ['title' => 'Web Development Guide', 'time' => '1 day ago']
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ACADEASE</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 0;
        }

        .dashboard-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #2c3e50;
            color: white;
            padding: 15px 30px;
            flex-wrap: wrap;
        }

        .profile-section {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .profile-picture .placeholder {
            width: 50px;
            height: 50px;
            background: #34495e;
            color: white;
            font-size: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .dashboard-stats {
            display: flex;
            gap: 15px;
        }

        .stat-item {
            background: #34495e;
            padding: 10px 20px;
            border-radius: 8px;
            font-weight: bold;
        }

        .dashboard-menu {
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .dashboard-menu a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        .dashboard-menu a:hover {
            text-decoration: underline;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
        }

        .main-content {
            max-width: 1000px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .student-profile-section {
            display: flex;
            gap: 30px;
            align-items: flex-start;
        }

        .student-profile-picture .placeholder {
            width: 100px;
            height: 100px;
            background: #3498db;
            color: white;
            font-size: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .student-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .info-item h4 {
            margin: 0;
            color: #2c3e50;
        }

        .info-item p {
            margin: 5px 0 0;
            color: #555;
        }

        .screenshot-btn,
        .pdf-access-btn {
            margin: 20px 10px 0;
            padding: 10px 20px;
            background: #3498db;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
        }

        .screenshot-btn:hover,
        .pdf-access-btn:hover {
            background: #2980b9;
        }

        .recent-pdfs {
            max-width: 1000px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        .recent-pdfs h3 {
            margin-top: 0;
        }

        .pdf-card {
            display: flex;
            align-items: center;
            gap: 15px;
            background: #ecf0f1;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .pdf-icon {
            font-size: 24px;
        }

        .pdf-info h4 {
            margin: 0;
            font-size: 18px;
        }

        .pdf-info small {
            color: #666;
        }

        @media screen and (max-width: 600px) {
            .dashboard-bar {
                flex-direction: column;
                align-items: flex-start;
            }
            .student-profile-section {
                flex-direction: column;
                align-items: center;
            }
        }
    </style>
</head>
<body>

    <div class="dashboard-bar">
        <div class="profile-section">
            <div class="profile-picture">
                <div class="placeholder">👤</div>
            </div>
            <div class="dashboard-stats">
                <div class="stat-item">
                    <span>Courses:</span>
                    <span class="stat-number"><?php echo $coursesCount; ?></span>
                </div>
            </div>
        </div>

        <div class="dashboard-menu">
            <a href="#">Home</a>
            <a href="#">Courses</a>
            <a href="#">Notes</a>
            <a href="#">Settings</a>
            <form action="logout.php" method="post" style="display:inline;">
                <button class="logout-btn" type="submit">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        <div class="student-profile-section">
            <div class="student-profile-picture">
                <div class="placeholder">👤</div>
            </div>
            <div class="student-info">
                <div class="student-info-grid">
                    <div class="info-item">
                        <h4>Name</h4>
                        <p><?php echo $studentName; ?></p>
                    </div>
                    <div class="info-item">
                        <h4>Student ID</h4>
                        <p><?php echo $studentID; ?></p>
                    </div>
                    <div class="info-item">
                        <h4>Branch</h4>
                        <p><?php echo $studentBranch; ?></p>
                    </div>
                    <div class="info-item">
                        <h4>Email</h4>
                        <p><?php echo $studentEmail; ?></p>
                    </div>
                    <div class="info-item">
                        <h4>Phone</h4>
                        <p><?php echo $studentPhone; ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <button class="screenshot-btn">Capture Page</button>
    <button class="pdf-access-btn">View Recent PDFs</button>

    <div class="recent-pdfs">
        <h3>Recently Viewed PDFs</h3>
        <?php foreach ($recentPdfs as $pdf): ?>
        <div class="pdf-card">
            <div class="pdf-icon">📄</div>
            <div class="pdf-info">
                <h4><?php echo $pdf['title']; ?></h4>
                <small>Viewed <?php echo $pdf['time']; ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

</body>
</html>
