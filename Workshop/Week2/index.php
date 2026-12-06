<?php
require_once 'functions.php';

$courses = [
    [
        "title" => "Python Programming",
        "description" => "Learn the fundamentals of Python, including variables, loops, functions, and conditional statements. Develop problem-solving skills by creating simple programs and real-world applications.",
        "image" => "Images/python.png",
        "alt" => "python icon",
        "category" => ["Level" => "Beginner", "Length" => "6 weeks"]
    ],
    [
        "title" => "Java Programming",
        "description" => "Explore Java programming and object-oriented concepts such as classes, objects, and inheritance. Learn to develop structured, reliable, and efficient applications.",
        "image" => "Images/java.png",
        "alt" => "java icon",
        "category" => ["Level" => "Intermediate", "Length" => "8 weeks"]
    ],
    [
        "title" => "Web Development",
        "description" => "Learn how to design and develop responsive websites using HTML, CSS, and JavaScript. Create interactive and user-friendly websites through practical projects.",
        "image" => "Images/webdev.png",
        "alt" => "webdev icon",
        "category" => ["Level" => "Beginner", "Length" => "4 weeks"]
    ],
    [
        "title" => "Cybersecurity",
        "description" => "Discover the fundamentals of network security, ethical hacking, and digital protection. Learn how to identify security threats and protect systems from cyberattacks.",
        "image" => "Images/cybersec.png",
        "alt" => "cybersec icon",
        "category" => ["Level" => "Intermediate", "Length" => "6 weeks"]
    ],
    [
        "title" => "Database Management",
        "description" => "Understand how to store, organise, and manage data using SQL. Learn to create databases, retrieve information, and perform essential database operations.",
        "image" => "Images/database.png",
        "alt" => "database icon",
        "category" => ["Level" => "Beginner", "Length" => "5 weeks"]
    ],
    [
        "title" => "Artificial Intelligence",
        "description" => "Explore the fundamentals of artificial intelligence and machine learning. Learn how computers process data, recognise patterns, and make intelligent predictions.",
        "image" => "Images/ai.png",
        "alt" => "ai icon",
        "category" => ["Level" => "Advanced", "Length" => "10 weeks"]
    ]
];


$beginnerCourses = getCoursesByLevel($courses, "Beginner");
$courseSummaries = getCourseSummaries($courses);
$totalWeeks = getTotalWeeks($courses);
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
      <ul class="nav-links">
        <li><a href="#course">Courses</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#Reviews">Reviews</a></li>
        <li><a href="#contact">Contact</a></li>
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
            <p class="hero-p">Explore 40,000+ teacher-created worksheets, hands-on activities, and learning games that build real skills!</p>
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
        <div class="courses">
          <?php foreach ($courses as $course): ?>
            <article class="card">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <p><?= $course["description"] ?></p>
                <p>Level: <?= $course["category"]["Level"] ?></p>
                <p>Length: <?= formatDuration((int) $course["category"]["Length"]) ?></p>
                <a href="#" class="card-link">Read more</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="courses-section" id="beginner-courses">
        <h2>Beginner Courses</h2>
        <div class="courses">
          <?php foreach ($beginnerCourses as $course): ?>
            <article class="card">
              <div class="card-body">
                <h3><?= $course["title"] ?></h3>
                <img src="<?= $course["image"] ?>" alt="<?= $course["alt"] ?>">
                <p><?= $course["description"] ?></p>
                <p>Level: <?= $course["category"]["Level"] ?></p>
                <p>Length: <?= formatDuration((int) $course["category"]["Length"]) ?></p>
                <a href="#" class="card-link">Read more</a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section id="course-summary">
        <h2>Course at a Glance</h2>
        <ul>
          <?php foreach ($courseSummaries as $summary): ?>
            <li><?= $summary ?></li>
          <?php endforeach; ?>
        </ul>
        <p>Total study time: <?= formatDuration($totalWeeks) ?></p>
      </section>
    </div>

    <div id="about">
      <h2>About Stummy</h2>
      <p>Stummy is an online learning platform founded in 2022 with the goal of making education accessible, enjoyable, and flexible for students. What started as a small platform offering programming tutorials has grown into a learning platform providing various IT courses, interactive exercises, and practical projects. Stummy aims to help students develop their knowledge, improve their technical skills, and build confidence through engaging learning experiences. Our mission is to empower students to learn at their own pace and prepare them for a successful future in the digital world.</p>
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
            <p>Stummy made learning Python so much easier. The lessons are simple to understand, and the practical exercises helped me improve my coding skills.</p>
          </div>
        </article>
        <article class="card">
          <div class="card-body">
            <h4>Pema Choesang</h4>
            <p>I love how easy it is to navigate the website. The courses are well organised, and I can learn at my own pace without feeling overwhelmed</p>
          </div>
        </article>
        <article class="card">
          <div class="card-body">
            <h4>Casper Shakya</h4>
            <p>A great platform for beginners interested in technology. The web development course helped me build my first website</p>
          </div>
        </article>
      </div>
    </div>
  </main>
  <footer id="contact">
    <h2>Contact</h2>
    <p class="footer-mail">stummy@gmail.com</p>
    <p class="footer-mail"> 982345678/ 9707612345</p>
    <figure>
      <img src="Images/stummylogo.png" alt="Stummy Logo">
      <figcaption>Stummy by L5CG3</figcaption>
    </figure>
  </footer>
</body>
</html>
