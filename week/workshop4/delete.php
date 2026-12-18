<?php

require __DIR__ . '/connect.php';

$id = filter_var(
    $_GET['id'] ?? '',
    FILTER_VALIDATE_INT
);

if ($id === false || $id < 1) {

    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT CourseID, Title, Image
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $del = $pdo->prepare(
            'DELETE FROM Course
             WHERE CourseID = :id'
        );

        $del->execute(['id' => $id]);
        $image = $record['Image'] ?? '';

        if (
            $del->rowCount() === 1 &&
            preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $image)
        ) {

            $path = __DIR__ . '/uploads/'
                . basename($image);

            if (is_file($path)) {
                unlink($path);
            }
        }

        header('Location: index.php');
        exit;

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $error = 'This record could not be deleted.';
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Delete Course - LearnSpace</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <nav class="navbar">
            <a href="index.php" class="logo">
                Learn<span>Space</span>
            </a>

            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="index.php#courses">Courses</a></li>
                <li><a href="add.php">Add Course</a></li>
            </ul>
        </nav>
    </header>

    <main>

        <section class="section">
            <h2>Delete Course</h2>

            <?php if ($error): ?>

                <p class="error">

                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>

                </p>

            <?php endif; ?>

            <p>
                Are you sure you want to delete

                <strong>
                    <?= htmlspecialchars($record['Title'], ENT_QUOTES, 'UTF-8') ?>
                </strong>?
            </p>

            <form method="post">

                <button type="submit">
                    Yes, delete
                </button>

                <a href="index.php">Cancel</a>
            </form>
        </section>
    </main>

    <footer>
        <p class="copyright">
            &copy; 2026 LearnSpace.
        </p>
    </footer>
</body>
</html>