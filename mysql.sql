CREATE DATABASE learnsphere_db;
USE learnsphere_db;

CREATE TABLE users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 username VARCHAR(50) UNIQUE,
 password VARCHAR(255),
 role ENUM('learner','instructor')
);

CREATE TABLE courses(
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(100),
 description TEXT,
 instructor_id INT
);

CREATE TABLE sessions(
 id INT AUTO_INCREMENT PRIMARY KEY,
 course_id INT,
 title VARCHAR(100),
 video_url VARCHAR(255)
);

CREATE TABLE watch_progress(
 id INT AUTO_INCREMENT PRIMARY KEY,
 student_id INT,
 session_id INT,
 watched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
