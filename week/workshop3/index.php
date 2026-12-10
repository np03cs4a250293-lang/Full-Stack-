<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LearnSpace - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <?php
    require_once 'functions.php';

    $courses = [

        [
            "title" => "Programming",
            "description" => "Learn programming fundamentals, coding logic and problem-solving skills.",
            "image" => "Images/image2.jpg",
            "alt" => "Programming and coding on a computer",
            "link" => "https://developer.mozilla.org/en-US/docs/Learn",
            "category" => [
                "Name" => "Language",
                "Level" => "Beginner",
                "Length" => "6 weeks"
            ]
        ],

        [
            "title" => "Study Skills",
            "description" => "Improve your learning techniques, research skills and time management.",
            "image" => "Images/image3.jpg",
            "alt" => "Student studying and reading notes",
            "link" => "https://owl.purdue.edu/",
            "category" => [
                "Name" => "Documentation",
                "Level" => "Intermediate",
                "Length" => "8 weeks"
            ]
        ],

        [
            "title" => "Graphic Design",
            "description" => "Discover creativity, typography, colors and modern design techniques.",
            "image" => "Images/image4.jpg",
            "alt" => "Graphic design and creative artwork",
            "link" => "https://www.canva.com/learn/",
            "category" => [
                "Name" => "Creativity",
                "Level" => "Beginner",
                "Length" => "5 weeks"
            ]
        ]

    ];

    $beginnerCourses = getCoursesByLevel($courses, "Beginner");

    $courseSummaries = getCourseSummaries($courses);

    $totalWeeks = getTotalWeeks($courses);

    ?>

    <header id="home">

        <nav class="navbar">

            <a href="#home" class="logo">
                Learn<span>Space</span>
            </a>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="#media">Media</a></li>
                <li><a href="#about">About</a></li>
            </ul>

        </nav>

        <section class="hero">

            <article class="hero-content">

                <p class="tagline">WELCOME TO LEARNSPACE</p>

                <h1>Make Learning Your Superpower.</h1>

                <p>
                    Discover useful courses, improve your skills,
                    explore educational resources and achieve
                    your academic goals with LearnSpace.
                </p>

                <a href="#courses" class="btn">
                    Explore Courses
                </a>

            </article>

            <figure class="hero-image">

                <img src="Images/image1.jpg" alt="Students studying together">

                <figcaption>
                    Learn together. Grow together.
                </figcaption>

            </figure>

        </section>

    </header>

    <main>

        <!-- Courses Section -->
        <section class="section" id="courses">

            <section class="section-heading">

                <p class="tagline">START LEARNING</p>

                <h2>Popular Learning Courses</h2>

                <p>
                    Explore different subjects and develop new skills.
                </p>

            </section>

            <section class="course-grid">

                <?php foreach ($courses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= $course["image"] ?>"
                            alt="<?= $course["alt"] ?>">

                        <section class="card-content">

                            <h3>
                                <?= $course["title"] ?>
                            </h3>

                            <p>
                                <?= $course["description"] ?>
                            </p>

                            <span>
                                <?= $course["category"]["Name"] ?>
                            </span>

                            <a href="<?= $course["link"] ?>" target="_blank" rel="noopener noreferrer">
                                Learn More →
                            </a>

                        </section>

                    </article>

                <?php endforeach; ?>

            </section>


            <!-- Beginner Courses -->
            <section class="section-heading filtered-heading">

                <p class="tagline">FILTERED COURSES</p>

                <h2>Beginner Courses</h2>

                <p>
                    Courses displayed according to the Beginner level.
                </p>

            </section>

            <section class="course-grid">

                <?php foreach ($beginnerCourses as $course): ?>

                    <article class="course-card">

                        <img
                            src="<?= $course["image"] ?>"
                            alt="<?= $course["alt"] ?>">

                        <section class="card-content">

                            <h3>
                                <?= $course["title"] ?>
                            </h3>

                            <p>
                                <?= $course["description"] ?>
                            </p>

                            <span>
                                <?= $course["category"]["Name"] ?>
                            </span>

                            <a href="<?= $course["link"] ?>" target="_blank" rel="noopener noreferrer">
                                Learn More →
                            </a>

                        </section>

                    </article>

                <?php endforeach; ?>

                <?php if (empty($beginnerCourses)): ?>

                    <p>No beginner courses found.</p>

                <?php endif; ?>

            </section>


            <!-- Course Summary -->
            <section class="section-heading summary-heading">

                <p class="tagline">COURSE OVERVIEW</p>

                <h2>Course at a Glance</h2>

                <p>
                    View all courses and their study durations.
                </p>

            </section>

            <ul class="course-summary">

                <?php foreach ($courseSummaries as $summary): ?>

                    <li>
                        <?= $summary ?>
                    </li>

                <?php endforeach; ?>

            </ul>

            <p class="total-weeks">

                Total study time:

                <?= formatDuration($totalWeeks) ?>

            </p>

        </section>


        <!-- Resources Section -->
        <section class="section resources" id="resources">

            <section class="section-heading">

                <p class="tagline">STUDY SMARTER</p>

                <h2>Learning Resources</h2>

                <p>
                    Useful resources to support your education.
                </p>

            </section>

            <section class="resource-grid">

                <article class="resource-card">

                    <h3>📚 Study Notes</h3>

                    <p>
                        Read notes and prepare for examinations.
                    </p>

                    <a href="https://openstax.org/" target="_blank" rel="noopener noreferrer">
                        Explore Notes →
                    </a>

                </article>

                <article class="resource-card">

                    <h3>🎥 Video Tutorials</h3>

                    <p>
                        Learn different topics through video lessons.
                    </p>

                    <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">
                        Watch Tutorials →
                    </a>

                </article>

                <article class="resource-card">

                    <h3>💻 Coding Resources</h3>

                    <p>
                        Practice programming and web development.
                    </p>

                    <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
                        Start Coding →
                    </a>

                </article>

                <article class="resource-card">

                    <h3>✍️ Writing Guides</h3>

                    <p>
                        Improve academic writing and communication.
                    </p>

                    <a href="https://owl.purdue.edu/" target="_blank" rel="noopener noreferrer">
                        Read Guides →
                    </a>

                </article>

            </section>

        </section>


        <!-- Multimedia Section -->
        <section class="section" id="media">

            <section class="section-heading">

                <p class="tagline">LEARN DIFFERENTLY</p>

                <h2>Multimedia Learning</h2>

                <p>
                    Enjoy educational content through video and audio.
                </p>

            </section>

            <section class="media-grid">

                <article class="media-card">

                    <h3>Educational Video</h3>

                    <video controls width="100%" poster="Images/image5.jpg">

                        <source src="Video/flower.mp4" type="video/mp4">

                        Your browser does not support video.

                    </video>

                    <p>
                        Watch this sample educational video lesson.
                    </p>

                </article>

                <article class="media-card">

                    <h3>Audio Learning</h3>

                    <img src="Images/image6.jpg" alt="Audio recording equipment">

                    <audio controls>

                        <source src="Audio/SoundHelix-Song-1.mp3" type="audio/mpeg">

                        Your browser does not support audio.

                    </audio>

                    <p>
                        Listen to sample audio content.
                    </p>

                </article>

            </section>

        </section>


        <!-- About Section -->
        <section class="about-section" id="about">

            <h2>About LearnSpace</h2>

            <p>
                LearnSpace is a student-focused learning platform
                designed to provide educational materials,
                tutorials and useful academic resources.
                Our goal is to make learning simple, accessible
                and enjoyable for everyone.
            </p>

        </section>

    </main>


    <!-- Sidebar -->
    <aside class="sidebar">

        <section class="sidebar-box">

            <h2>📢 Announcements</h2>

            <article>

                <h3>Welcome to Week 1!</h3>

                <p>
                    Explore the platform and start your learning journey.
                </p>

            </article>

            <article>

                <h3>New Learning Resources</h3>

                <p>
                    Check out our latest educational resources.
                </p>

            </article>

        </section>


        <section class="sidebar-box">

            <h2>📅 Study Checklist</h2>

            <ul>
                <li>Review lecture notes</li>
                <li>Practice coding</li>
                <li>Read educational articles</li>
                <li>Complete assignments</li>
            </ul>

        </section>


        <figure class="sidebar-image">

            <img
                src="Images/image7.jpg"
                alt="Student studying and writing notes">

            <figcaption>
                Keep learning every day!
            </figcaption>

        </figure>

    </aside>


    <!-- Footer -->
    <footer>

        <section class="footer-content">

            <section>

                <h2>LearnSpace</h2>

                <p>
                    Your journey towards better learning starts here.
                </p>

            </section>


            <section>

                <h3>Quick Links</h3>

                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#courses">Courses</a></li>
                    <li><a href="#resources">Resources</a></li>
                    <li><a href="#about">About</a></li>
                </ul>

            </section>


            <section>

                <h3>Useful Websites</h3>

                <ul>

                    <li>
                        <a href="https://www.khanacademy.org/" target="_blank" rel="noopener noreferrer">
                            Khan Academy
                        </a>
                    </li>

                    <li>
                        <a href="https://www.w3schools.com/" target="_blank" rel="noopener noreferrer">
                            W3Schools
                        </a>
                    </li>

                    <li>
                        <a href="https://developer.mozilla.org/" target="_blank" rel="noopener noreferrer">
                            MDN Web Docs
                        </a>
                    </li>

                </ul>

            </section>

        </section>


        <p class="copyright">
            &copy; 2026 LearnSpace.
        </p>

    </footer>

</body>

</html>