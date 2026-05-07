CREATE DATABASE IF NOT EXISTS swastik_school;
USE swastik_school;

CREATE TABLE admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL DEFAULT 'Admin',
    role ENUM('admin', 'principal') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE teachers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL,
    qualification VARCHAR(255),
    contact VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE classes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    class_name INT NOT NULL, -- 1 to 5
    section VARCHAR(10) NOT NULL, -- A, B
    teacher_id INT,
    FOREIGN KEY (teacher_id) REFERENCES teachers(id) ON DELETE SET NULL
);

CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(150) NOT NULL,
    dob DATE,
    gender ENUM('Male', 'Female', 'Other'),
    parent_name VARCHAR(150),
    contact VARCHAR(20),
    class_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE SET NULL
);

CREATE TABLE subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    class_id INT,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

CREATE TABLE attendance (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT,
    date DATE NOT NULL,
    status ENUM('Present', 'Absent') DEFAULT 'Present',
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE
);

CREATE TABLE exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_name VARCHAR(150) NOT NULL,
    class_id INT,
    date DATE,
    FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
);

CREATE TABLE marks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    exam_id INT,
    student_id INT,
    subject_id INT,
    marks_obtained DECIMAL(5,2),
    total_marks DECIMAL(5,2) DEFAULT 100.00,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

-- Dummy Data Insertion --
-- Admin Password 'admin123'
INSERT INTO admins (username, password, name) VALUES ('admin', '$2y$10$tZ26sV3lZ5.t52.R0U8.4eqK5R5m.i1A85lX0l5y6wFhYdYf4B8Tq', 'Principal Swastik');

-- Teacher Password 'teacher123'
INSERT INTO teachers (username, password, name, qualification, contact, address) VALUES 
('teacher1', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Ramesh Kumar', 'M.A. B.Ed', '9876543210', 'Ahmedabad, Gujarat'),
('teacher2', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Suresh Patel', 'M.Sc. B.Ed', '9876543211', 'Surat, Gujarat');
('teacher3', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Neha Sharma', 'M.A. B.Ed', '9876500001', 'Ahmedabad, Gujarat'),
('teacher4', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Ravi Patel', 'M.Sc. B.Ed', '9876500002', 'Surat, Gujarat'),
('teacher5', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Ankit Mehta', 'B.A. B.Ed', '9876500003', 'Vadodara, Gujarat'),
('teacher6', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Pooja Shah', 'M.Com. B.Ed', '9876500004', 'Rajkot, Gujarat'),
('teacher7', '$2y$10$w85xN8E6rF.4Q/3/4rS1tOMY6.1Y2G4A.iH.5F8vT/w/p9R/.78pG', 'Kunal Desai', 'M.Sc. B.Ed', '9876500005', 'Ahmedabad, Gujarat');

-- Classes
INSERT INTO classes (class_name, section, teacher_id) VALUES 
(1, 'A', 1),
(2, 'A', 2),
(3, 'A', NULL),
(4, 'A', NULL),
(5, 'A', NULL);

-- Students Password 'student123'
INSERT INTO students (username, password, name, dob, gender, parent_name, contact, class_id) VALUES 
('student1', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Rahul Sharma', '2016-05-10', 'Male', 'Rajesh Sharma', '9876543222', 1),
('student2', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Priya Singh', '2016-08-15', 'Female', 'Manoj Singh', '9876543233', 1),
('student3', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Amit Verma', '2015-02-20', 'Male', 'Sunil Verma', '9876543244', 2),
('student4', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Sneha Gupta', '2016-03-12', 'Female', 'Vikram Gupta', '9876543255', 1),
('student5', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Rohan Jain', '2016-07-22', 'Male', 'Anil Jain', '9876543266', 1),
('student6', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Kavya Patel', '2015-11-05', 'Female', 'Raj Patel', '9876543277', 2),
('student7', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Arjun Mehta', '2015-09-18', 'Male', 'Deepak Mehta', '9876543288', 2),
('student8', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Ananya Rao', '2014-01-30', 'Female', 'Suresh Rao', '9876543299', 3),
('student9', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Vikrant Kumar', '2014-06-14', 'Male', 'Ravi Kumar', '9876543300', 3),
('student10', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Pooja Desai', '2013-04-25', 'Female', 'Mahesh Desai', '9876543311', 4),
('student11', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Karan Shah', '2013-12-08', 'Male', 'Nitin Shah', '9876543322', 4),
('student12', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Meera Iyer', '2012-10-17', 'Female', 'Krishna Iyer', '9876543333', 5),
('student13', '$2y$10$4B96uK1g2E8/8nS.k0L//u98lJ5M7T1lK.wV88.p//e638hZ7D9hW', 'Aditya Nair', '2012-05-29', 'Male', 'Sanjay Nair', '9876543344', 5);

-- Subjects
INSERT INTO subjects (subject_name, class_id) VALUES 
('Maths', 1), ('English', 1), ('Science', 1), ('Computer', 1), ('GK', 1),
('Maths', 2), ('English', 2), ('Science', 2), ('Computer', 2), ('GK', 2);

--attendance
INSERT INTO attendance (student_id, date, status) VALUES
(1, '2026-04-26', 'Present'),
(2, '2026-04-26', 'Absent'),
(3, '2026-04-26', 'Present'),
(4, '2026-04-26', 'Present'),
(5, '2026-04-26', 'Absent'),
(6, '2026-04-26', 'Present'),
(7, '2026-04-26', 'Present'),
(8, '2026-04-26', 'Present'),
(9, '2026-04-26', 'Absent'),
(10, '2026-04-26', 'Present'),
(11, '2026-04-26', 'Present'),
(12, '2026-04-26', 'Present'),
(13, '2026-04-26', 'Present');