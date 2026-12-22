
-- =============================================
-- WEEK 3: FULL STACK WEB DEVELOPMENT
-- Student Learning Resource Platform
-- Database: np03cs4s260020
-- =============================================


-- TASK 1: Check existing tables

SHOW TABLES;


-- TASK 2: Describe Courses table

DESCRIBE Courses;


-- TASK 3: Describe Resources table

DESCRIBE Resources;


-- TASK 4: Display all Courses

SELECT * FROM Courses;


-- TASK 5: Display all Resources

SELECT * FROM Resources;


-- TASK 6: Insert sample courses

INSERT INTO Courses
(CourseID, CourseName, Description, Level, Duration, CourseImage)
VALUES
(1, 'Concept of AI', 'Introduction to Artificial Intelligence', 'Beginner', '8 Weeks', 'images/ai.jpg'),
(2, 'Object-Oriented Design and Programming', 'Learn Java and OOP concepts', 'Intermediate', '10 Weeks', 'images/java.jpg'),
(3, 'Full Stack Development', 'Learn frontend and backend development', 'Beginner', '12 Weeks', 'images/fullstack.jpg'),
(4, 'Internet Software Architecture', 'Learn web architecture', 'Intermediate', '10 Weeks', 'images/architecture.jpg'),
(5, 'Computational Mathematics', 'Mathematics for computing', 'Beginner', '8 Weeks', 'images/maths.jpg');


-- TASK 7: Insert sample resources

INSERT INTO Resources
(CourseID, ResourceTitle, ResourceDescription, ResourceType, ResourceURL)
VALUES
(1, 'Introduction to AI', 'Basic AI learning notes', 'PDF', 'resources/ai.pdf'),
(1, 'AI Tutorial', 'Video introduction to AI', 'Video', 'resources/ai.mp4'),
(2, 'Java OOP Notes', 'Java programming notes', 'PDF', 'resources/java.pdf'),
(2, 'Java Tutorial', 'Java programming video', 'Video', 'resources/java.mp4'),
(3, 'HTML and CSS Guide', 'Frontend development notes', 'PDF', 'resources/html.pdf'),
(3, 'PHP Introduction', 'Backend development tutorial', 'Video', 'resources/php.mp4'),
(4, 'Web Architecture Notes', 'Architecture learning material', 'PDF', 'resources/architecture.pdf');


-- TASK 8: SELECT queries

-- Display all courses
SELECT * FROM Courses;

-- Display all resources
SELECT * FROM Resources;

-- Display selected course information
SELECT CourseName, Level, Duration
FROM Courses;


-- TASK 9: INNER JOIN

SELECT
Courses.CourseName,
Resources.ResourceTitle,
Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- TASK 10: LEFT JOIN

SELECT
Courses.CourseName,
Resources.ResourceTitle
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID;


-- TASK 11: CREATE VIEW

CREATE OR REPLACE VIEW course_resources AS
SELECT
Courses.CourseName,
Resources.ResourceTitle,
Resources.ResourceType
FROM Courses
INNER JOIN Resources
ON Courses.CourseID = Resources.CourseID;

-- Display the VIEW
SELECT * FROM course_resources;


-- TASK 12: COUNT and GROUP BY

SELECT
Courses.CourseName,
COUNT(Resources.ResourceID) AS TotalResources
FROM Courses
LEFT JOIN Resources
ON Courses.CourseID = Resources.CourseID
GROUP BY Courses.CourseID, Courses.CourseName;


-- TASK 13: COMMON TABLE EXPRESSION (CTE)

WITH ResourceCounts AS (
    SELECT
    CourseID,
    COUNT(*) AS TotalResources
    FROM Resources
    GROUP BY CourseID
)

SELECT
Courses.CourseName,
COALESCE(ResourceCounts.TotalResources, 0) AS TotalResources
FROM Courses
LEFT JOIN ResourceCounts
ON Courses.CourseID = ResourceCounts.CourseID;



