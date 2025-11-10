CREATE DATABASE IF NOT EXISTS college_attendance_db;
USE college_attendance_db;

CREATE TABLE faculty (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  username VARCHAR(50),
  password VARCHAR(50)
);

CREATE TABLE courses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  course_name VARCHAR(100),
  faculty_id INT,
  FOREIGN KEY (faculty_id) REFERENCES faculty(id)
);

CREATE TABLE students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100),
  username VARCHAR(50),
  password VARCHAR(50),
  course_id INT,
  FOREIGN KEY (course_id) REFERENCES courses(id)
);

CREATE TABLE attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  course_id INT,
  attendance_date DATE,
  status CHAR(1),
  marked_by INT,
  FOREIGN KEY (student_id) REFERENCES students(id),
  FOREIGN KEY (course_id) REFERENCES courses(id),
  FOREIGN KEY (marked_by) REFERENCES faculty(id)
);

-- sample data
INSERT INTO faculty (name, username, password) VALUES
('Dr. Smith', 'smith', '1234');

INSERT INTO courses (course_name, faculty_id) VALUES
('Computer Science 101', 1);

INSERT INTO students (name, username, password, course_id) VALUES
('John Doe', 'john', '1234', 1),
('Jane Roe', 'jane', '1234', 1);
