<?php
require 'auth_check.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);

if ($id === false || $id < 1) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    'SELECT * FROM WSP_Course WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}

$errors = [];

$title = $course['CourseName'] ?? '';
$description = $course['Description'] ?? '';
$duration = $course['Duration'] ?? '';
$categoryId = (int)$course['CategoryID'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $duration = trim($_POST['duration'] ?? '');

    $categoryId = filter_var(
        $_POST['category_id'] ?? '',
        FILTER_VALIDATE_INT
    );

    if ($title === '' || mb_strlen($title) > 100) {
        $errors[] = 'Enter a valid course name.';
    }

    if ($description === '') {
        $errors[] = 'Enter a description.';
    }

    if (!ctype_digit($duration) || (int)$duration < 1 || strlen($duration) > 50) {
        $errors[] = 'Enter a valid duration in weeks.';
    }

    if ($categoryId === false || $categoryId < 1) {
        $errors[] = 'Please choose a valid category.';
    } else {
        $check = $pdo->prepare(
            'SELECT COUNT(*) FROM WSP_Category
             WHERE CategoryID = :id'
        );

        $check->execute(['id' => $categoryId]);

        if (!$check->fetchColumn()) {
            $errors[] = 'Category does not exist.';
        }
    }

    $maxSize = 2 * 1024 * 1024; // 2 MB
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    $thumbnailFile = null;
    $uploadedPath = null;
    $mime = null;
    $file = $_FILES['file'] ?? null;

    // 1. Validate only. Nothing is saved yet.
    if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'The upload failed. Please try again.';
        } elseif ($file['size'] > $maxSize) {
            $errors[] = 'File is too large (maximum 2 MB).';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']); // the real type
            if (!isset($allowed[$mime])) {
                $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
                $mime = null;
            }
        }
    }

    // 2. Move the file only when every check has passed.
    if (!$errors && $mime !== null) {
        $thumbnailFile = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        $uploadedPath = __DIR__ . '/uploads/' . $thumbnailFile;
        if (!move_uploaded_file($file['tmp_name'], $uploadedPath)) {
            $errors[] = 'The image could not be saved.';
            $thumbnailFile = null;
            $uploadedPath = null;
        }
    }

    // 3. Save to the database.
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE WSP_Course
                 SET CourseName = :title,
                     Description = :description,
                     Duration = :duration,
                     CategoryID = :category,
                     Image = COALESCE(:thumbnail, Image)
                 WHERE CourseID = :id'
            );

            $stmt->execute([
                'thumbnail' => $thumbnailFile,
                'title' => $title,
                'description' => $description,
                'duration' => $duration,
                'category' => $categoryId,
                'id' => $id
            ]);

            if ($thumbnailFile !== null && preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $course['Image'] ?? '')) {
                $path = __DIR__ . '/uploads/'
                    . basename($course['Image']);
                if (is_file($path)) {
                    unlink($path);
                }
            }
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            if ($uploadedPath !== null && is_file($uploadedPath)) {
                unlink($uploadedPath); // remove the unused new upload
            }
            error_log($e->getMessage());
            $errors[] = 'The record could not be saved. Please try again.';
        }
    }
}

$categories = $pdo->query(
    'SELECT CategoryID, Level FROM WSP_Category
     ORDER BY Level'
)->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Edit Course - Stummy</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header class="site-header">
    <nav>
        <a href="index.php" class="logo">Stummy</a>

        <ul class="nav-links">
            <li><a href="index.php">Home</a></li>
            <li><a href="add.php">Add Course</a></li>
        <li><a href="logout.php">Logout</a></li>
        </ul>
    </nav>
</header>

<hr>

<main>

    <h2>Edit Course</h2>

    <?php if ($errors): ?>
        <ul class="errors">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        <li><a href="logout.php">Logout</a></li>
        </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">

        <label for="title">Course Name</label><br>

        <input type="text" id="title" name="title"
        value="<?= htmlspecialchars($title) ?>">

        <br><br>

        <label for="description">Description</label><br>

        <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

        <br><br>

        <label for="duration">Duration (Weeks)</label><br>

        <input type="number" id="duration" name="duration"
        value="<?= htmlspecialchars($duration) ?>">

        <br><br>

        <label for="category_id">Category</label><br>

        <select id="category_id" name="category_id">

            <option value="">-- Choose a category --</option>

            <?php foreach ($categories as $c): ?>

                <option value="<?= (int)$c['CategoryID'] ?>"
                    <?= (int)$c['CategoryID'] === $categoryId
                    ? 'selected' : '' ?>>

                    <?= htmlspecialchars($c['Level']) ?>

                </option>

            <?php endforeach; ?>

        </select>

        <br><br>

        <label for="file">Image (JPG, PNG or WEBP, maximum 2 MB)</label>
        <input type="file" id="file" name="file"
               accept="image/jpeg,image/png,image/webp">
        <br><br>
        <button type="submit">Save Changes</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>

