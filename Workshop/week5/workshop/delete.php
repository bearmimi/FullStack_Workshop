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
    'SELECT CourseID, CourseName, Image FROM WSP_Course
     WHERE CourseID = :id'
);

$stmt->execute(['id' => $id]);
$course = $stmt->fetch();

if (!$course) {
    exit('Record not found.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        'DELETE FROM WSP_Course WHERE CourseID = :id'
    );

    $stmt->execute(['id' => $id]);

    if (preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $course['Image'] ?? '')) {
        $path = __DIR__ . '/uploads/'
            . basename($course['Image']);
        if (is_file($path)) {
            unlink($path);
        }
    }

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Delete Course - Stummy</title>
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

    <h2>Delete Course</h2>

    <br>

    <p>
        Are you sure you want to delete
        <strong>
            <?= htmlspecialchars($course['CourseName'] ?? '') ?>
        </strong>?
    </p>

    <br>

    <form method="post">

        <button type="submit">Yes, Delete</button>

        <a href="index.php">Cancel</a>

    </form>

</main>

</body>
</html>
