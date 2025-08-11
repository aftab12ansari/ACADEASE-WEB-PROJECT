-- Create database
CREATE DATABASE IF NOT EXISTS acadease_db;
USE acadease_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Semesters table
CREATE TABLE IF NOT EXISTS semesters (
    id INT PRIMARY KEY AUTO_INCREMENT,
    semester_number INT NOT NULL,
    duration VARCHAR(50) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Subjects table
CREATE TABLE IF NOT EXISTS subjects (
    id INT PRIMARY KEY AUTO_INCREMENT,
    semester_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (semester_id) REFERENCES semesters(id) ON DELETE CASCADE
);

-- Notes table
CREATE TABLE IF NOT EXISTS notes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    file_path VARCHAR(255) NOT NULL,
    subject_id INT NOT NULL,
    uploaded_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES admins(id)
);

-- Videos table
CREATE TABLE IF NOT EXISTS videos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    video_url VARCHAR(255) NOT NULL,
    thumbnail_url VARCHAR(255) NOT NULL,
    duration VARCHAR(10) NOT NULL,
    subject_id INT NOT NULL,
    uploaded_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES admins(id)
);

-- Feedback table
CREATE TABLE IF NOT EXISTS feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Model papers table
CREATE TABLE IF NOT EXISTS model_papers (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    subject_id INT NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    uploaded_by INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE,
    FOREIGN KEY (uploaded_by) REFERENCES admins(id)
);

-- Insert default admin user (password: admin123)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$8K1p/a0dR1Ux5Yq1z4J9UOQZz4Zz4Zz4Zz4Zz4Zz4Zz4Zz4Zz4Zz4');

-- Insert sample semesters
INSERT INTO semesters (semester_number, duration, description) VALUES
(1, '6 months', 'First semester of the academic year'),
(2, '6 months', 'Second semester of the academic year'),
(3, '6 months', 'Third semester of the academic year'),
(4, '6 months', 'Fourth semester of the academic year'),
(5, '6 months', 'Fifth semester of the academic year'),
(6, '6 months', 'Sixth semester of the academic year'),
(7, '6 months', 'Seventh semester of the academic year'),
(8, '6 months', 'Eighth semester of the academic year');

-- Insert sample subjects for semester 1
INSERT INTO subjects (semester_id, name, description) VALUES
(1, 'Introduction to Programming', 'Basic concepts of programming and problem-solving'),
(1, 'Digital Electronics', 'Fundamentals of digital circuits and systems'),
(1, 'Mathematics I', 'Calculus and linear algebra'),
(1, 'Physics', 'Basic principles of physics'),
(1, 'English Communication', 'Communication skills and technical writing');

-- Insert sample subjects for semester 2
INSERT INTO subjects (semester_id, name, description) VALUES
(2, 'Data Structures', 'Implementation and analysis of data structures'),
(2, 'Object-Oriented Programming', 'Principles and practices of OOP'),
(2, 'Mathematics II', 'Advanced calculus and probability'),
(2, 'Computer Organization', 'Computer architecture and organization'),
(2, 'Environmental Studies', 'Environmental science and sustainability'); 