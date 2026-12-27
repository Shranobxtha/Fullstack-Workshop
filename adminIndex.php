<?php
require 'session_config.php';
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once 'functions.php';

// ---- Full list: used by Beginner, Intermediate and "at a glance" ----
$allStmt = $pdo->prepare(
  'SELECT LPAD(c.c_id, 2, "0") AS id,
          r.card_type AS card,
          r.img_alt,
          r.img_src,
          c.c_question AS question,
          c.c_title AS title,
          c.c_description AS description,
          c.c_readMore AS read_more,
          cat.cat_level,
          c.c_length
   FROM wp_Course c
   INNER JOIN wp_Resource r ON c.res_id = r.res_id
   INNER JOIN wp_Category cat ON c.cat_id = cat.cat_id
   ORDER BY c.c_id'
);
$allStmt->execute();
$allCourses = $allStmt->fetchAll();

// Temporary bridge for the old "category" shape
foreach ($allCourses as $i => $row) {
  $allCourses[$i]['category'] = [
    'Level' => $row['cat_level'],
    'Length' => $row['c_length']
  ];
}

$beginnerCourses = getCoursesByLevel($allCourses, "Beginner");
$intermediateCourses = getCoursesByLevel($allCourses, "Intermediate");
$courseSummaries = getCourseSummaries($allCourses);
$totalWeeks = getTotalWeeks($allCourses);

// ---- Popular Courses: search, filter, pagination ----
$search = trim($_GET['q'] ?? '');
$levelId = filter_var($_GET['level'] ?? '', FILTER_VALIDATE_INT);
$page = max(1, (int) ($_GET['page'] ?? 1));
$perPage = 10;

$where = [];
$params = [];

if ($search !== '') {
  $where[] = 'c.c_title LIKE :search';
  $params['search'] = '%' . $search . '%';
}
if ($levelId !== false && $levelId > 0) {
  $where[] = 'c.cat_id = :level';
  $params['level'] = $levelId;
}

// $where holds only fixed SQL text; every user value is bound below.
$whereSql = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$fromSql = ' FROM wp_Course c
             INNER JOIN wp_Resource r ON c.res_id = r.res_id
             INNER JOIN wp_Category cat ON c.cat_id = cat.cat_id';

// Count with the SAME FROM, JOIN and WHERE
$count = $pdo->prepare('SELECT COUNT(*)' . $fromSql . $whereSql);
$count->execute($params);
$totalRecords = (int) $count->fetchColumn();
$totalPages = max(1, (int) ceil($totalRecords / $perPage));

// Fix an out-of-range page before working out the offset
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

$sql = 'SELECT LPAD(c.c_id, 2, "0") AS id,
               c.c_id AS course_id,
               r.card_type AS card,
               r.img_alt,
               r.img_src,
               c.c_question AS question,
               c.c_title AS title,
               c.c_description AS description,
               c.c_readMore AS read_more'
     . $fromSql . $whereSql
     . ' ORDER BY c.c_id'
     . ' LIMIT :limit OFFSET :offset';

$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
  $stmt->bindValue(':' . $key, $value);
}
$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$courses = $stmt->fetchAll();

// The levels for the filter dropdown
$levels = $pdo->query(
  'SELECT cat_id, cat_level FROM wp_Category ORDER BY cat_id'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">

	<meta name="viewport" content="width=device-width,
	initial-scale=1.0">
	<title>Student Learning Platform</title>
  <link rel="icon" type="image/png" href="/images/Logo.png">
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header class="site-header">
		<nav>
			<a href="adminIndex.php" class="logo">Student <span>Learning</span> <span>Platform</span></a>

			<ul class="nav-links">
				<li><a href="adminIndex.php/#popular">Courses</a></li>
				<li><a href="add.php">Add Course</a></li>
				<li><a href="adminIndex.php/#video">Videos</a></li>
				<li><a href="adminIndex.php/#about">About Us</a></li>
			</ul>

			<ul class="nav-login">
        <li><a href="logout.php" class="button" id="login">Logout</a></li>
			</ul>
		</nav>
	</header>

	<main>
		<div class="content">
			<section class="hero">
				<figure>
					<img src="https://cdn.mos.cms.futurecdn.net/3eSHhTo4WUYwXJUpMCxEUo-1280-80.jpg.webp" alt="Coding">
					<figcaption>Learning to Code</figcaption>
				</figure>
				<div class="hero-text">
          			<p class="eyebrow">Coding is Fun!</p>
          			<h1>Learn to code, Code to create, Create to inspire.</h1>
			        <p>Choose a selection of courses we offer and bring your ideas in the real world.</p>
          			<a href="#popular" class="button">Get Started</a>
       	</div>
      </section>
      <section class="gallery-section" id="popular">
        <h2>Popular Courses</h2>
        <form method="get" action="index.php#popular" class="search-form">
          <input type="search" name="q" placeholder="Search courses"
                 value="<?= htmlspecialchars($search) ?>">
          <select name="level">
            <option value="">All levels</option>
            <?php foreach ($levels as $l): ?>
              <option value="<?= (int) $l['cat_id'] ?>"
                <?= (int) $l['cat_id'] === $levelId ? 'selected' : '' ?>>
                <?= htmlspecialchars($l['cat_level']) ?>
              </option>
            <?php endforeach; ?>
          </select>
          <button type="submit">Search</button>
          <a href="index.php#popular">Reset</a>
        </form>
        <div class="gallery">
          <?php
            if (!$courses) {
              echo "<p>No records found.</p>";
            }

            $n = ($page - 1) * $perPage;

            foreach ($courses as $course) {
              $n++;
              echo "<article class='" . htmlspecialchars($course['card']) . "'>";
              echo "<img src='" . htmlspecialchars($course['img_src'] ?? '') . "' alt='" . htmlspecialchars($course['img_alt']) . "' referrerpolicy='no-referrer'>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>" . str_pad((string) $n, 2, '0', STR_PAD_LEFT) . "</span>" . htmlspecialchars($course['question']) . "</p>";
              echo "  <h3>" . htmlspecialchars($course['title']) . "</h3>";
              echo "  <p>" . htmlspecialchars($course['description']) . "</p>";
              echo "  <a href='" . htmlspecialchars($course['read_more'] ?? '#') . "' class='card-link'>Read more</a>";
              echo "  <a href='edit.php?id=" . (int) $course['course_id'] . "' class='card-link'>Edit</a>";
              echo "  <a href='delete.php?id=" . (int) $course['course_id'] . "' class='card-link'>Delete</a>";
              echo "</div>";
              echo "</article>";
            }
          ?>
        </div>
        <?php if ($totalPages > 1): ?>
          <nav class="pagination">
            <?php
              // Keep the search and filter values in every page link
              for ($i = 1; $i <= $totalPages; $i++) {
                $linkParams = ['page' => $i];
                if ($search !== '') {
                  $linkParams['q'] = $search;
                }
                if ($levelId !== false && $levelId > 0) {
                  $linkParams['level'] = $levelId;
                }
                $url = 'adminIndex.php?' . http_build_query($linkParams) . 'adminIndex.php/#popular';
                $class = ($i === $page) ? " class='current'" : '';
                echo "<a href='" . htmlspecialchars($url) . "'$class>$i</a> ";
              }
            ?>
          </nav>
        <?php endif; ?>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner Courses</h2>
        <div class="gallery">
          <?php
            foreach ($beginnerCourses as $course) {
              echo "<article class='{$course['card']}'>";
              echo "<img src='{$course['img_src']}' alt='{$course['img_alt']}' referrerpolicy='no-referrer'>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>{$course['id']}</span>{$course['question']}</p>";
              echo "  <h3>{$course['title']}</h3>";
              echo "  <p>{$course['description']}</p>";
              echo "  <a href='{$course['read_more']}' class='card-link'>Read more</a>";
              echo "  <a href='edit.php?id=" . (int) $course['course_id'] . "' class='card-link'>Edit</a>";
              echo "  <a href='delete.php?id=" . (int) $course['course_id'] . "' class='card-link'>Delete</a>";
              echo "</div>";
              echo "</article>"; 
            }
          ?>
        </div>
      </section>

      <section class="gallery-section" id="intermediate">
        <h2>Intermediate Courses</h2>
        <div class="gallery">
          <?php
            foreach ($intermediateCourses as $course) {
              echo "<article class='{$course['card']}'>";
              echo "<img src='{$course['img_src']}' alt='{$course['img_alt']}' referrerpolicy='no-referrer'>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>{$course['id']}</span>{$course['question']}</p>";
              echo "  <h3>{$course['title']}</h3>";
              echo "  <p>{$course['description']}</p>";
              echo "  <a href='{$course['read_more']}' class='card-link'>Read more</a>";
              echo "  <a href='edit.php?id=" . (int) $course['course_id'] . "' class='card-link'>Edit</a>";
              echo "  <a href='delete.php?id=" . (int) $course['course_id'] . "' class='card-link'>Delete</a>";
              echo "</div>";
              echo "</article>"; 
            }
          ?>
        </div>
      </section>

      <section class="gallery-section" id="glance">
        <h2>Courses at a glance</h2>
          <?php
            echo "<ul>";
            foreach ($courseSummaries as $summary) {
              echo "<li>$summary</li>";
            }
            echo "</ul>";
            echo "<p>Total study time: " . formatDuration($totalWeeks) . "</p>"; 
          ?>
      </section>

      <section class="gallery-section" id="video">
        <h2>Video Guides</h2>
        <div class="gallery">
          <?php
            $videoCourses = [
              ["id"=>"01", "card"=>"card feature", "mkv"=>"videos/php.mkv", "webm"=>"videos/php.webm", "question"=>"Wanna Become a Backend Web Developer?", "title"=>"PHP / MYSQL", "description"=>"This is a PHP video tutorial for beginners.", "read_more" => "https://www.youtube.com/watch?v=AfAuoPvfWKU"],
              ["id"=>"02", "card"=>"card", "mkv"=>"videos/java.mkv", "webm"=>"videos/java.webm", "question"=>"Wanna create an android app?", "title"=>"Java", "description"=>"This is a beginner tutorial course for Java programming.", "read_more" => "https://www.youtube.com/watch?v=A74TOX803D0"],
              ["id"=>"03", "card"=>"card", "mkv"=>"videos/html.mkv", "webm"=>"videos/html.webm", "question"=>"Wanna create a website?", "title"=>"HTML5 / CSS3", "description"=>"This is a beginner friendly tutorial for HTML5 and CSS3.", "read_more" => "https://www.youtube.com/watch?v=G3e-cpL7ofc"],
              ["id"=>"04", "card"=>"card", "mkv"=>"videos/python.mkv", "webm"=>"videos/python.webm", "question"=>"Become a data Scientist", "title"=>"Python", "description"=>"A beginner friendly tutorial for Python Programming language.", "read_more" => "https://www.youtube.com/watch?v=nHAPcZRg9VM"],
              ["id"=>"05", "card"=>"card", "mkv"=>"videos/unity.mkv", "webm"=>"videos/unity.webm", "question"=>"Create a game with Unity", "title"=>"Unity", "description"=>"An easy guide to using Unity Engine for game development.", "read_more" => "https://www.youtube.com/watch?v=XtQMytORBmM"]
            ];

            foreach ($videoCourses as $course) {
              echo "<article class='{$course['card']}'>";
              echo "<video controls>";
              echo "  <source src='{$course['mkv']}' type='video/mkv'>";
              echo "  <source src='{$course['webm']}' type='video/webm'>";
              echo "  Your Browser does not support this video playback.";
              echo "</video>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>{$course['id']}</span>{$course['question']}</p>";
              echo "  <h3>{$course['title']}</h3>";
              echo "  <p>{$course['description']}</p>";
              echo "  <a href='{$course['read_more']}' target='_blank' class='card-link'>View Full Video</a>";
              echo "</div>";
              echo "</article>"; 
            }
          ?>
        </div>
      </section>

  	</div>

    <aside id="about">
      <h2>About</h2>

      <figure>
        <img src="images/Logo.png" alt="Logo">
        <figcaption>Student Learning Platform.</figcaption>
      </figure>

      <p>We teach a different variety of techonologies to enable people to innovate and invent through step by step guides and tasks for a betterment of IT in Nepal.</p>

      <h3 id="teaching">Teaching Methods</h3>
      <dl class="meta-list">
        <dt>Video guides</dt>
        <dd>We provide direct access to useful videos.</dd>
        <dt>Evaluation</dt>
        <dd>Task based evaluation is done to ensure implementation of learnings.</dd>
        <dt>Online Sessions</dt>
        <dd>We conduct online sessions on a weekly basis to further explain the topics with live demo.</dd>
      </dl>

      <h3>Enjoy a relaxing music while you study.</h3>
      <p>Play this music only when you feel distracted.</p>
      <audio controls>
        <source src="audios/start.mp3" type="audio/mpeg">
        <source src="audios/start.ogg" type="audio/ogg">
        Your browser does not support audio element.
      </audio>
    </aside>

</main>

<footer id="contact">
    <p>Kathmandu</p>
    <p class="footer-mail"><a href="#">slp@xyz.com</a>
    </p>
    <small>Built for Enabling people to code.</small>
</footer>


</body>
</html>