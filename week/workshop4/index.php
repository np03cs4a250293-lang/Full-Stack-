<?php

require_once __DIR__ . '/connect.php';

$search = is_string($_GET['q'] ?? null)
    ? trim($_GET['q'])
    : '';

$filter = is_string($_GET['filter'] ?? null)
    ? trim($_GET['filter'])
    : '';

$page = max(
    1,
    (int)filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT)
);

$perPage = 10;
$categoryStmt = $pdo->prepare(
    'SELECT CategoryID, CategoryName
     FROM CourseCategory
     ORDER BY CategoryName'
);

$categoryStmt->execute();
$categories = $categoryStmt->fetchAll();
$where = [];
$params = [];

if ($search !== '') {
    $where[] = 'c.Title LIKE :search';
    $params['search'] = '%' . $search . '%';
}

if ($filter !== '') {
    $where[] = 'c.CategoryID = :filter';
    $params['filter'] = $filter;
}

$whereSql = $where
    ? ' WHERE ' . implode(' AND ', $where)
    : '';

$fromSql = ' FROM Course c
             INNER JOIN CourseCategory cc
             ON c.CategoryID = cc.CategoryID';

$count = $pdo->prepare(
    'SELECT COUNT(*)' . $fromSql . $whereSql
);

$count->execute($params);
$totalRecords = (int)$count->fetchColumn();
$totalPages = max(
    1,
    (int)ceil($totalRecords / $perPage)
);

$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT
            c.CourseID,
            c.Title,
            c.Description,
            c.Image,
            c.AltText,
            c.Link,
            c.Level,
            c.DurationWeeks,
            cc.CategoryName'
        . $fromSql
        . $whereSql
        . ' ORDER BY c.CourseID DESC
            LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>LearnSpace - Student Learning Platform</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header id="home">
        <nav class="navbar">
            <a href="#home" class="logo">
                Learn<span>Space</span>
            </a>

            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#courses">Courses</a></li>
                <li><a href="add.php">Add Course</a></li>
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

                <img src="Images/image1.jpg"
                     alt="Students studying together">

                <figcaption>
                    Learn together. Grow together.
                </figcaption>

            </figure>
        </section>
    </header>

    <main>

        <section class="section" id="courses">
            <section class="section-heading">

                <p class="tagline">START LEARNING</p>

                <h2>Popular Learning Courses</h2>

                <p>
                    Explore different subjects and develop new skills.
                </p>

            </section>

            <form method="get"
                  action="index.php#courses"
                  class="course-search">

                <input type="search"
                       name="q"
                       aria-label="Search courses"
                       placeholder="Search courses"
                       value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>">

                <select name="filter"
                        aria-label="Filter by category">

                    <option value="">All Categories</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?= (int)$category['CategoryID'] ?>"
                            <?= (string)$filter === (string)$category['CategoryID'] ? 'selected' : '' ?>>

                            <?= htmlspecialchars($category['CategoryName'], ENT_QUOTES, 'UTF-8') ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <button type="submit">
                    Search
                </button>

                <a href="index.php#courses">
                    Reset
                </a>

            </form>

            <section class="course-grid">

                <?php if (!$courses): ?>

                    <p>No records found.</p>

                <?php endif; ?>

                <?php foreach ($courses as $course): ?>

                    <article class="course-card">

                        <?php

                        $image = $course['Image'] ?? '';
                        $imageSrc = '';

                        if (
                            preg_match(
                                '/^[a-f0-9]{32}\.(jpg|png|webp)$/D',
                                $image
                            )
                        ) {

                            $imageSrc = 'uploads/' . $image;

                        } elseif (
                            preg_match(
                                '~^Images/[a-zA-Z0-9_ .-]+\.(jpg|jpeg|png|webp|gif)$~iD',
                                $image
                            )
                        ) {

                            $imageSrc = $image;
                        }

                        ?>

                        <?php if ($imageSrc !== ''): ?>

                            <img
                                src="<?= htmlspecialchars($imageSrc, ENT_QUOTES, 'UTF-8') ?>"
                                alt="<?= htmlspecialchars($course['AltText'] ?? '', ENT_QUOTES, 'UTF-8') ?>">

                        <?php endif; ?>

                        <section class="card-content">

                            <h3>
                                <?= htmlspecialchars($course['Title'], ENT_QUOTES, 'UTF-8') ?>
                            </h3>

                            <p>
                                <?= htmlspecialchars($course['Description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <span>
                                <?= htmlspecialchars($course['CategoryName'], ENT_QUOTES, 'UTF-8') ?>
                            </span>

                            <p>
                                Level:
                                <?= htmlspecialchars($course['Level'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                            </p>

                            <p>
                                Duration:
                                <?= (int)$course['DurationWeeks'] ?>
                                weeks
                            </p>

                            <?php if (
                                in_array(
                                    parse_url($course['Link'] ?? '', PHP_URL_SCHEME),
                                    ['http', 'https'],
                                    true
                                )
                            ): ?>

                                <a
                                    href="<?= htmlspecialchars($course['Link'], ENT_QUOTES, 'UTF-8') ?>"
                                    target="_blank"
                                    rel="noopener noreferrer">

                                    Learn More →

                                </a>

                            <?php endif; ?>

                            <p>
                                <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">
                                    Delete
                                </a>
                            </p>

                        </section>
                    </article>

                <?php endforeach; ?>

            </section>

            <?php if ($totalPages > 1): ?>

                <nav class="course-pages"
                     aria-label="Course pagination">

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                        <?php

                        $linkParams = ['page' => $i];

                        if ($search !== '') {
                            $linkParams['q'] = $search;
                        }

                        if ($filter !== '') {
                            $linkParams['filter'] = $filter;
                        }

                        $url = 'index.php?'
                            . http_build_query($linkParams)
                            . '#courses';

                        ?>

                        <a href="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>"
                           <?= $i === $page ? 'aria-current="page"' : '' ?>>

                            <?= $i ?>

                        </a>

                    <?php endfor; ?>

                </nav>

            <?php endif; ?>

        </section>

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

                    <a href="https://openstax.org/"
                       target="_blank"
                       rel="noopener noreferrer">

                        Explore Notes →

                    </a>

                </article>

                <article class="resource-card">

                    <h3>🎥 Video Tutorials</h3>

                    <p>
                        Learn different topics through video lessons.
                    </p>

                    <a href="https://www.khanacademy.org/"
                       target="_blank"
                       rel="noopener noreferrer">

                        Watch Tutorials →

                    </a>

                </article>

                <article class="resource-card">

                    <h3>💻 Coding Resources</h3>

                    <p>
                        Practice programming and web development.
                    </p>

                    <a href="https://developer.mozilla.org/"
                       target="_blank"
                       rel="noopener noreferrer">

                        Start Coding →

                    </a>

                </article>

                <article class="resource-card">

                    <h3>✍️ Writing Guides</h3>

                    <p>
                        Improve academic writing and communication.
                    </p>

                    <a href="https://owl.purdue.edu/"
                       target="_blank"
                       rel="noopener noreferrer">

                        Read Guides →

                    </a>

                </article>

            </section>

        </section>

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

                    <video controls
                           style="width: 100%;"
                           poster="Images/image5.jpg">

                        <source src="Video/flower.mp4"
                                type="video/mp4">

                        Your browser does not support video.

                    </video>

                    <p>
                        Watch this sample educational video lesson.
                    </p>

                </article>

                <article class="media-card">

                    <h3>Audio Learning</h3>

                    <img src="Images/image6.jpg"
                         alt="Audio recording equipment">

                    <audio controls>

                        <source src="Audio/SoundHelix-Song-1.mp3"
                                type="audio/mpeg">

                        Your browser does not support audio.

                    </audio>

                    <p>
                        Listen to sample audio content.
                    </p>

                </article>

            </section>

        </section>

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

            <img src="Images/image7.jpg"
                 alt="Student studying and writing notes">

            <figcaption>
                Keep learning every day!
            </figcaption>

        </figure>

    </aside>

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

                        <a href="https://www.khanacademy.org/"
                           target="_blank"
                           rel="noopener noreferrer">

                            Khan Academy

                        </a>

                    </li>

                    <li>

                        <a href="https://www.w3schools.com/"
                           target="_blank"
                           rel="noopener noreferrer">

                            W3Schools

                        </a>

                    </li>

                    <li>

                        <a href="https://developer.mozilla.org/"
                           target="_blank"
                           rel="noopener noreferrer">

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