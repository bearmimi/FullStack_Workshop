<?php
require __DIR__ . '/session_config.php';
require __DIR__ . '/connect.php';
require __DIR__ . '/functions.php';

$search = trim($_GET['q'] ?? '');
$courseId = filter_var(
    $_GET['course'] ?? '',
    FILTER_VALIDATE_INT
);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'r.CourseName LIKE :search';
    $params['search'] = '%' . $search . '%';
}
if ($courseId !== false && $courseId > 0) {
    $where[] = 'r.CategoryID = :course';
    $params['course'] = $courseId;
}
// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM WSP_Course r
             INNER JOIN WSP_Category c ON r.CategoryID = c.CategoryID';

// Count with the SAME FROM, JOIN and WHERE.
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset.
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT r.CourseID, r.CourseName AS title, r.Description AS description, c.Level,
               r.Image AS image, r.Alt AS alt, r.Duration AS Length'
     . $fromSql . $whereSql
     . ' ORDER BY r.CourseID DESC'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

$levels = $pdo->query('SELECT CategoryID, Level FROM WSP_Category ORDER BY Level')->fetchAll();

// Retrieve beginner courses
$stmt = $pdo->prepare(
    'SELECT WSP_Course.CourseID,
    CourseName AS title,
    Description AS description,
    Image AS image,
    Alt AS alt,
    Duration AS Length,
    Level
    FROM WSP_Course
    INNER JOIN WSP_Category
    ON WSP_Course.CategoryID = WSP_Category.CategoryID
    WHERE Level = :level'
);

$stmt->execute(['level' => 'Beginner']);
$beginnerCourses = $stmt->fetchAll();

// Course summaries and total weeks
$courseSummaries = [];
$totalWeeks = 0;

foreach ($courses as $course) {
    $courseSummaries[] = $course['title'] . ' - ' . $course['Level'];
    $totalWeeks += (int) $course['Length'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Learning Resource Platform</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>

  <header class="site-header">
    <nav>
      <a href="#" class="logo">Stummy</a>

      <ul class="nav-links home-nav">
        <li><a href="#course">Courses</a></li>
        <li><a href="add.php">Add Course</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#Reviews">Reviews</a></li>
        <li><a href="#contact">Contact</a></li>
        <li class="account-links">
          <?php if (isset($_SESSION['user_id'])): ?>
            <a href="logout.php">Logout</a>
          <?php else: ?>
            <a href="login.php">Login</a>
            <a href="register.php" class="register-link">Register</a>
          <?php endif; ?>
        </li>
      </ul>
    </nav>
  </header>

  <hr>

  <main>
    <div class="content">

      <section class="hero">
        <div class="hero-main">
          <div class="hero-text">
            <h1>Fall into learning</h1>

            <p class="hero-p">
              Explore 40,000+ teacher-created worksheets,
              hands-on activities, and learning games
              that build real skills!
            </p>

            <a href="#course" class="button">Join for Free</a>
          </div>
        </div>

        <aside class="side-text">
          <h2>Recently added</h2>

          <ul>
            <li>Vocabulary exercises</li>
            <li>Logical exercises</li>
            <li>Math exercises</li>
            <li>Moral exercises</li>
            <li>Science exercises</li>
          </ul>
        </aside>
      </section>

      <section class="courses-section" id="course">
        <h2>Courses</h2>

        <form method="get" action="index.php">
            <input type="search" name="q" placeholder="Search courses"
                   value="<?= htmlspecialchars($search) ?>">

            <select name="course">
                <option value="">All levels</option>
                <?php foreach ($levels as $c): ?>
                    <option value="<?= (int) $c['CategoryID'] ?>"
                        <?= (int) $c['CategoryID'] === $courseId ? 'selected' : '' ?>>
                        <?= htmlspecialchars($c['Level']) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit">Search</button>
            <a href="index.php">Reset</a>
        </form>

        <div class="courses">

          <?php if (!$courses): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($courses as $course): ?>
            
            <article class="card">
              <div class="card-body">

                <h3>
                  <?= htmlspecialchars($course["title"]) ?>
                </h3>

                <img
                  src="<?= htmlspecialchars(courseImage($course["image"] ?? '')) ?>"
                  alt="<?= htmlspecialchars($course["alt"] ?? '') ?>"
                >

                <p>
                  <?= htmlspecialchars($course["description"] ?? '') ?>
                </p>

                <p>
                  Level: <?= htmlspecialchars($course["Level"]) ?>
                </p>

                <p>
                  Length: <?= htmlspecialchars(formatDuration((int) $course["Length"])) ?>
                </p>

                <a href="#" class="card-link">Read more</a>

                <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">Edit</a>

                <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">Delete</a>

              </div>
            </article>

          <?php endforeach; ?>

        </div>
        <div class="pagination">
          <?php
          // Keep the search and filter values in every page link.
          for ($i = 1; $i <= $totalPages; $i++) {
              $linkParams = ['page' => $i];
              if ($search !== '') {
                  $linkParams['q'] = $search;
              }
              if ($courseId !== false && $courseId > 0) {
                  $linkParams['course'] = $courseId;
              }
              $url = 'index.php?' . http_build_query($linkParams);
              echo '<a href="' . htmlspecialchars($url) . '">' . $i . '</a> ';
          }
          ?>
        </div>
      </section>

      <?php if ($search === '' && !$courseId): ?>
      <section class="courses-section" id="beginner-courses">
        <h2>Beginner Courses</h2>

        <div class="courses">
          
          <?php if (!$beginnerCourses): ?>
            <p>No records found.</p>
          <?php endif; ?>

          <?php foreach ($beginnerCourses as $course): ?>

            <article class="card">
              <div class="card-body">

                <h3>
                  <?= htmlspecialchars($course["title"]) ?>
                </h3>

                <img
                  src="<?= htmlspecialchars(courseImage($course["image"] ?? '')) ?>"
                  alt="<?= htmlspecialchars($course["alt"] ?? '') ?>"
                >

                <p>
                  <?= htmlspecialchars($course["description"] ?? '') ?>
                </p>

                <p>
                  Level: <?= htmlspecialchars($course["Level"]) ?>
                </p>

                <p>
                  Length: <?= htmlspecialchars(formatDuration((int) $course["Length"])) ?>
                </p>

                <a href="#" class="card-link">Read more</a>

                <a href="edit.php?id=<?= (int)$course['CourseID'] ?>">Edit</a>

                <a href="delete.php?id=<?= (int)$course['CourseID'] ?>">Delete</a>

              </div>
            </article>

          <?php endforeach; ?>

        </div>
      </section>

      <?php endif; ?>
      <section id="course-summary">
        <h2>Course at a Glance</h2>

        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= htmlspecialchars($summary) ?></li>
          <?php endforeach; ?>
        </ul>

        <p>
          Total study time:
          <?= htmlspecialchars(formatDuration($totalWeeks)) ?>
        </p>

      </section>

    </div>

    <div id="about">
      <h2>About Stummy</h2>

      <p>
        Stummy is an online learning platform founded in 2022
        with the goal of making education accessible, enjoyable,
        and flexible for students. What started as a small
        platform offering programming tutorials has grown into
        a learning platform providing various IT courses,
        interactive exercises, and practical projects.
        Stummy aims to help students develop their knowledge,
        improve their technical skills, and build confidence
        through engaging learning experiences. Our mission is
        to empower students to learn at their own pace and
        prepare them for a successful future in the digital world.
      </p>
    </div>

    <div id="video">

      <video width="400" controls>
        <source src="Images/video.mp4" type="video/mp4">
        Your browser does not support HTML video.
      </video>

      <br>

      <audio controls>
        <source src="Images/audio.mp3" type="audio/mpeg">
        Your browser does not support the audio element.
      </audio>

    </div>

    <div id="Reviews">
      <h2>Reviews</h2>

      <div class="user-reviews">

        <article class="card">
          <div class="card-body">

            <h4>Ram Bahadur</h4>

            <p>
              Stummy made learning Python so much easier.
              The lessons are simple to understand, and the
              practical exercises helped me improve my coding skills.
            </p>

          </div>
        </article>

        <article class="card">
          <div class="card-body">

            <h4>Pema Choesang</h4>

            <p>
              I love how easy it is to navigate the website.
              The courses are well organised, and I can learn
              at my own pace without feeling overwhelmed.
            </p>

          </div>
        </article>

        <article class="card">
          <div class="card-body">

            <h4>Casper Shakya</h4>

            <p>
              A great platform for beginners interested in
              technology. The web development course helped
              me build my first website.
            </p>

          </div>
        </article>

      </div>
    </div>

  </main>

  <footer id="contact">

    <h2>Contact</h2>

    <p class="footer-mail">stummy@gmail.com</p>

    <p class="footer-mail">982345678/ 9707612345</p>

    <figure>
      <img src="Images/stummylogo.png" alt="Stummy Logo">
      <figcaption>Stummy by L5CG3</figcaption>
    </figure>

  </footer>

</body>
</html>