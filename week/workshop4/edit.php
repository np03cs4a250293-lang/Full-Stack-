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
    'SELECT
        CourseID,
        Title,
        Description,
        Image,
        AltText,
        Link,
        Level,
        DurationWeeks,
        CategoryID
     FROM Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$record = $stmt->fetch();

if (!$record) {
    exit('Record not found.');
}

$title = $record['Title'];
$description = $record['Description'] ?? '';
$altText = $record['AltText'] ?? '';
$link = $record['Link'] ?? '';
$level = $record['Level'] ?? '';
$durationWeeks = (string)$record['DurationWeeks'];
$categoryID = $record['CategoryID'];
$errors = [];
$levels = ['Beginner', 'Intermediate', 'Advanced'];

$stmt = $pdo->prepare(
    'SELECT CategoryID, CategoryName
     FROM CourseCategory
     ORDER BY CategoryName'
);

$stmt->execute();
$categories = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $altText = trim($_POST['altText'] ?? '');
    $link = trim($_POST['link'] ?? '');
    $level = trim($_POST['level'] ?? '');
    $durationWeeks = trim($_POST['durationWeeks'] ?? '');
    $categoryID = $_POST['categoryID'] ?? '';

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required and must not exceed 150 characters.';
    }

    if ($description === '') {
        $errors[] = 'Description is required.';
    }

    if (mb_strlen($altText) > 255) {
        $errors[] = 'Alt text must not exceed 255 characters.';
    }

    if (
        !filter_var($link, FILTER_VALIDATE_URL) ||
        !in_array(
            parse_url($link, PHP_URL_SCHEME),
            ['http', 'https'],
            true
        ) ||
        mb_strlen($link) > 255
    ) {
        $errors[] = 'Enter a valid HTTP or HTTPS course link.';
    }

    if (!in_array($level, $levels, true)) {
        $errors[] = 'Select a valid course level.';
    }

    $duration = filter_var(
        $durationWeeks,
        FILTER_VALIDATE_INT
    );

    if ($duration === false || $duration < 1) {
        $errors[] = 'Duration must be a positive whole number.';
    }

    $category = filter_var(
        $categoryID,
        FILTER_VALIDATE_INT
    );

    if ($category === false || $category < 1) {
        $errors[] = 'Select a valid category.';
    } else {

        $stmt = $pdo->prepare(
            'SELECT CategoryID
             FROM CourseCategory
             WHERE CategoryID = :id'
        );

        $stmt->execute(['id' => $category]);

        if (!$stmt->fetch()) {
            $errors[] = 'Selected category does not exist.';
        }
    }

    $maxSize = 2 * 1024 * 1024;
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $imageFile = null;
    $imagePath = null;
    $mime = null;

    $file = $_FILES['file'] ?? null;

    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        }
        elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } 
        else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    if (!$errors && $mime !== null) {

        $imageFile = bin2hex(random_bytes(16))
            . '.' . $allowed[$mime];
        $imagePath = __DIR__ . '/uploads/' . $imageFile;

        if (!move_uploaded_file($file['tmp_name'], $imagePath)) {
            $errors[] = 'The image could not be saved.';
            $imageFile = null;
            $imagePath = null;
        }
    }

    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE Course
                 SET
                    Title = :title,
                    Description = :description,
                    Image = COALESCE(:image, Image),
                    AltText = :altText,
                    Link = :link,
                    Level = :level,
                    DurationWeeks = :durationWeeks,
                    CategoryID = :categoryID
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'title' => $title,
                'description' => $description,
                'image' => $imageFile,
                'altText' => $altText,
                'link' => $link,
                'level' => $level,
                'durationWeeks' => $duration,
                'categoryID' => $category,
                'id' => $id
            ]);

            if ($imageFile !== null && $stmt->rowCount() !== 1) {
                throw new PDOException('Course could not be updated.');
            }

        } catch (PDOException $e) {

            if ($imagePath !== null && is_file($imagePath)) {
                unlink($imagePath);
            }

            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }

        if (!$errors) {
            $oldImage = $record['Image'] ?? '';

            if (
                $imageFile !== null &&
                preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $oldImage)
            ) {

                $oldPath = __DIR__ . '/uploads/'
                    . basename($oldImage);

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            header('Location: index.php');
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Edit Course - LearnSpace</title>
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
            <h2>Edit Course</h2>

            <?php if ($errors): ?>

                <ul class="errors">

                    <?php foreach ($errors as $error): ?>

                        <li>
                            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

            <form method="post" enctype="multipart/form-data">

                <p>
                    <label for="title">Course Title</label> <br>
                    <input type="text"
                           id="title"
                           name="title"
                           maxlength="150"
                           value="<?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>">
                </p>

                <p>
                    <label for="description">Description</label> <br>
                    <textarea id="description"
                              name="description"
                              rows="5"><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
                </p>

                <p>
                    <label for="altText">Image Alt Text</label> <br>
                    <input type="text"
                           id="altText"
                           name="altText"
                           maxlength="255"
                           value="<?= htmlspecialchars($altText, ENT_QUOTES, 'UTF-8') ?>">
                </p>

                <p>
                    <label for="link">Course Link</label> <br>
                    <input type="url"
                           id="link"
                           name="link"
                           maxlength="255"
                           value="<?= htmlspecialchars($link, ENT_QUOTES, 'UTF-8') ?>">
                </p>

                <p>
                    <label for="level">Level</label> <br>
                    <select id="level" name="level">
                        <option value="">Select Level</option>

                        <?php foreach ($levels as $option): ?>

                            <option
                                value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>"
                                <?= $level === $option ? 'selected' : '' ?>>

                                <?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </p>

                <p>
                    <label for="durationWeeks">
                        Duration (Weeks)
                    </label>
                    <br>

                    <input type="number"
                           id="durationWeeks"
                           name="durationWeeks"
                           min="1"
                           step="1"
                           value="<?= htmlspecialchars($durationWeeks, ENT_QUOTES, 'UTF-8') ?>">
                </p>

                <p>
                    <label for="categoryID">Category</label> <br>
                    <select id="categoryID" name="categoryID">
                        <option value="">Select Category</option>

                        <?php foreach ($categories as $category): ?>

                            <option
                                value="<?= (int)$category['CategoryID'] ?>"
                                <?= (string)$categoryID === (string)$category['CategoryID'] ? 'selected' : '' ?>>

                                <?= htmlspecialchars($category['CategoryName'], ENT_QUOTES, 'UTF-8') ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </p>

                <p>
                    <label for="file">
                        Image (JPG, PNG or WEBP, maximum 2 MB)
                    </label> <br>
                    <input type="file"
                           id="file"
                           name="file"
                           accept="image/jpeg,image/png,image/webp">
                </p>

                <p>
                    <small>
                        Leave this empty to keep the current image.
                    </small>
                </p>

                <button type="submit">Save changes</button>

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