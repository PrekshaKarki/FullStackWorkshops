
<?php

require_once 'functions.php';

// Course details stored in an associative array
$featuredCourses = [

    [
        "title" => "Full Stack Development",
        "description" => "Focuses on building complete web applications using frontend technologies, backend development, databases and server-side programming.",
        "image" => "images/fullstack.jpeg",
        "alt" => "Full Stack Development",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Concept of AI",
        "description" => "Introduces the fundamentals of Artificial Intelligence, intelligent systems and machine learning to solve real-world problems.",
        "image" => "images/ai.jpeg",
        "alt" => "Artificial Intelligence",
        "category" => [
            "Level" => "Beginner",
            "Length" => "4 weeks"
        ]
    ],

    [
        "title" => "Object-Oriented Design and Programming",
        "description" => "Covers classes, objects, inheritance, encapsulation and polymorphism to develop structured and reusable software.",
        "image" => "images/oopd.jpeg",
        "alt" => "Object-Oriented Programming",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Computational Mathematics",
        "description" => "Covers algebra, vectors, matrices and calculus to solve mathematical problems related to computing.",
        "image" => "images/mathematics.jpeg",
        "alt" => "Computational Mathematics",
        "category" => [
            "Level" => "Beginner",
            "Length" => "3 weeks"
        ]
    ],

    [
        "title" => "Internet Software Architecture",
        "description" => "Explores the design and structure of web-based software, including client-server architecture, web protocols and application integration.",
        "image" => "images/architecture.jpeg",
        "alt" => "Internet Software Architecture",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "6 weeks"
        ]
    ]

];

// Task 3 and 4: Calling reusable functions

$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

// Testing require_once again
require_once 'functions.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnSpace - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- Header and Navigation -->
    <header id="home">

        <div class="branding">
            <h1>LearnSpace</h1>
            <p>Your Space to Learn and Grow</p>
        </div>

        <nav>
            <ul>
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#favourite">Favourite</a></li>
                <li><a href="#contact">Contact</a></li>
                <li><a href="#about">About</a></li>
            </ul>
        </nav>

    </header>

    <!-- Main Content -->
    <main>

        <!-- Featured Image -->
        <section class="photo-section">

            <figure>
                <img src="images/architecture.jpeg" alt="A workspace for studying and learning">

                <figcaption>
                    Create your own space for learning, exploring and growing.
                </figcaption>
            </figure>

        </section>

        <!-- Main Content and Sidebar Layout -->
        <div class="page-layout">

            <div class="main-content">

                <!-- All Courses Section -->
                <section id="courses">

                    <h1>My Courses</h1>

                    <p class="section-intro">
                        Explore the subjects and skills I am currently learning.
                    </p>

                    <div class="course-container">

                        <?php foreach ($featuredCourses as $course): ?>

                            <article>

                                <div class="course-box">

                                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                                        alt="<?= htmlspecialchars($course["alt"]) ?>">

                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                </div>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p class="course-info">
                                    Level: <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    <br>
                                    Duration: <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <!-- Beginner Courses -->
                <section id="beginner-courses">

                    <h1>Beginner Courses</h1>

                    <p class="section-intro">
                        Start learning with these beginner-friendly subjects.
                    </p>

                    <div class="course-container">

                        <?php foreach ($beginnerCourses as $course): ?>

                            <article>

                                <div class="course-box">

                                    <img src="<?= htmlspecialchars($course["image"]) ?>"
                                        alt="<?= htmlspecialchars($course["alt"]) ?>">

                                    <h3><?= htmlspecialchars($course["title"]) ?></h3>

                                </div>

                                <p>
                                    <?= htmlspecialchars($course["description"]) ?>
                                </p>

                                <p class="course-info">
                                    Level: <?= htmlspecialchars($course["category"]["Level"]) ?>
                                    <br>
                                    Duration: <?= htmlspecialchars($course["category"]["Length"]) ?>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </section>

                <!-- Course Summary -->
                <section id="course-summary">

                    <h1>Course at a Glance</h1>

                    <ul>

                        <?php foreach ($courseSummaries as $summary): ?>

                            <li><?= htmlspecialchars($summary) ?></li>

                        <?php endforeach; ?>

                    </ul>

                    <h3>
                        Total study time: <?= $totalWeeks ?> weeks
                    </h3>

                </section>

                <!-- Learning Resources -->
                <section id="resources">

                    <h1>Learning Resources</h1>

                    <div class="resource-container">

                        <article class="resource-card">
                            <h3>W3Schools</h3>
                            <p>Learn HTML, CSS, JavaScript and other programming languages.</p>
                            <a href="https://www.w3schools.com/" target="_blank">Explore W3Schools</a>
                        </article>

                        <article class="resource-card">
                            <h3>MDN Web Docs</h3>
                            <p>Explore web development documentation, guides and examples.</p>
                            <a href="https://developer.mozilla.org/" target="_blank">Explore MDN</a>
                        </article>

                        <article class="resource-card">
                            <h3>freeCodeCamp</h3>
                            <p>Practise programming and improve your development skills.</p>
                            <a href="https://www.freecodecamp.org/" target="_blank">Explore freeCodeCamp</a>
                        </article>

                    </div>

                </section>

                <!-- Video Section -->
                <section id="video-section">

                    <h1>My Learning Video</h1>

                    <p>Watch educational videos to improve your understanding.</p>

                    <video width="560" controls>

                        <source src="videos/myvideo.mp4" type="video/mp4">

                        Your browser does not support the video tag.

                    </video>

                </section>

                <!-- Audio Section -->
                <section id="audio-section">

                    <h1>Study Audio</h1>

                    <p>Listen to educational audio while studying.</p>

                    <audio controls>

                        <source src="audio/study-audio.mp3" type="audio/mpeg">

                        Your browser does not support the audio tag.

                    </audio>

                </section>

                <!-- Favourite Section -->
                <section id="favourite">

                    <h1>My Favourite</h1>

                    <p>
                        Here are some of my favourite things and interests.
                        I enjoy learning new skills, exploring technology
                        and being creative.
                    </p>

                </section>

                <!-- About Section -->
                <section id="about">

                    <h1>About LearnSpace</h1>

                    <p>
                        Welcome to LearnSpace! This platform provides an
                        overview of academic courses, educational resources
                        and multimedia learning materials. It is designed
                        to make learning more organised and accessible.
                    </p>

                </section>

            </div>

            <!-- Sidebar -->
            <aside id="sidebar">

                <section class="sidebar-card">

                    <h2>Study Tips</h2>

                    <ul>
                        <li>Create a daily study timetable.</li>
                        <li>Take short breaks between study sessions.</li>
                        <li>Practise coding regularly.</li>
                        <li>Revise your lessons every week.</li>
                        <li>Set achievable learning goals.</li>
                    </ul>

                </section>

                <section class="sidebar-card">

                    <h2>Announcements</h2>

                    <p><strong>Stay organised!</strong></p>

                    <p>
                        Keep track of your assignments, practical work
                        and upcoming academic deadlines.
                    </p>

                </section>

                <section class="sidebar-card">

                    <h2>Quick Links</h2>

                    <ul>
                        <li><a href="#courses">My Courses</a></li>
                        <li><a href="#resources">Learning Resources</a></li>
                        <li><a href="#video-section">Learning Videos</a></li>
                        <li><a href="#audio-section">Study Audio</a></li>
                    </ul>

                </section>

            </aside>

        </div>

        <!-- Contact Section -->
        <section id="contact">

            <h1>Contact Me</h1>

            <p>
                Email:
                <a href="mailto:preksha2karkee@gmail.com">
                    preksha2karkee@gmail.com
                </a>
            </p>

            <p>Phone: +977 9804631995</p>

            <p>Location: Kathmandu, Nepal</p>

        </section>

    </main>

    <!-- Footer -->
    <footer>

        <p>&copy; 2026 LearnSpace. All Rights Reserved.</p>

        <p>Designed for learning and growth.</p>

    </footer>

</body>
</html>
