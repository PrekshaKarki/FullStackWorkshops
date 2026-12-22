CREATE TABLE IF NOT EXISTS w4_courses (
    CourseID INT AUTO_INCREMENT PRIMARY KEY,
    CourseTitle VARCHAR(150) NOT NULL,
    CourseDescription VARCHAR(500) NULL,
    CourseLevel VARCHAR(20) NOT NULL DEFAULT 'Beginner',
    CourseImage VARCHAR(255) NULL
);

INSERT INTO w4_courses (CourseTitle, CourseDescription, CourseLevel) VALUES
('Full Stack Web Development', 'Build websites with PHP and MySQL.', 'Intermediate'),
('Object Oriented Design', 'Classes, objects and design principles.', 'Intermediate'),
('Artificial Intelligence', 'An introduction to AI concepts.', 'Advanced'),
('Mathematics', 'Core mathematics for computing.', 'Beginner'),
('Computer Architecture', 'How a computer works inside.', 'Beginner');