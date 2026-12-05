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
			<a href="#" class="logo">Student <span>Learning</span> <span>Platform</span></a>

			<ul class="nav-links">
				<li><a href="#popular">Courses</a></li>
				<li><a href="#forums">Forums</a></li>
				<li><a href="#video">Videos</a></li>
				<li><a href="#about">About Us</a></li>
			</ul>

			<ul class="nav-login">
				<li><a href="#login" class="button" id="login">Login</a></li>
				<li><a href="#signup" class="button" id="SignUp">Sign Up</a></li>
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
        <div class="gallery">
          <?php
            require_once 'functions.php';

            $courses = [
              ["id"=>"01", "card"=>"card feature", "img_alt"=>"PHP/MYSQL logo", "img_src"=>"https://miro.medium.com/v2/resize:fit:828/format:webp/0*yQiGbHGeV0tko6EW.png", "question"=>"Wanna Become a Backend Web Developer?", "title"=>"PHP / MYSQL", "description"=>"This course helps you with the basics of PHP and MYSQL so that you can make your website dynamic and alive.","category"=>["Level"=>"Intermediate", "Length"=>3] , "read_more" => "#"],
              ["id"=>"02", "card"=>"card", "img_alt"=>"Java logo", "img_src"=>"https://static.vecteezy.com/system/resources/thumbnails/048/332/150/small/java-programming-language-java-logo-free-png.png", "question"=>"Wanna create an android app?", "title"=>"Java", "description"=>"This is a beginner course in Java for app development for android systems. You learn the basics first then create your own app.","category"=>["Level"=>"Intermediate", "Length"=>4] , "read_more" => "#"],
              ["id"=>"03", "card"=>"card", "img_alt"=>"HTML5/CSS3 logo", "img_src"=>"https://play-lh.googleusercontent.com/EeM4ZGle00SEQIaYV0cRcI7ieGeoub_1DkeC4sxXrg87_URoL6E-kQzYZyCbrWS4s9TdQZut3w-UlqfClqljuLo", "question"=>"Wanna create a website?", "title"=>"HTML5 / CSS3", "description"=>"This course helps you to create any website and implement styling of your choosing. You will learn the basics of HTML5 and CSS3 and learn to make a resonsive site.","category"=>["Level"=>"Beginner", "Length"=>7] , "read_more" => "#"],
              ["id"=>"04", "card"=>"card", "img_alt"=>"Python logo", "img_src"=>"https://thumb.wikimedia.org/wikipedia/commons/thumb/c/c3/Python-logo-notext.svg/3840px-Python-logo-notext.svg.png?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=thumbnail", "question"=>"Become a data Scientist", "title"=>"Python", "description"=>"In this course you begin with the basics of Python and then learn to use the Numpy library and implement different models to analyze data.","category"=>["Level"=>"Beginner", "Length"=>12] , "read_more" => "#"],
              ["id"=>"05", "card"=>"card", "img_alt"=>"Unity logo", "img_src"=>"https://cdn.icon-icons.com/icons2/233/PNG/512/Unity_26208.png", "question"=>"Create a game with Unity", "title"=>"Unity", "description"=>"This course offers you a comprehensive guidance on creating games in the Unity Engine.","category"=>["Level"=>"Intermediate", "Length"=>1] , "read_more" => "#"]
            ];

            $beginnerCourses = getCoursesByLevel($courses, "Beginner");
            $intermediateCourses = getCoursesByLevel($courses, "Intermediate");
            $courseSummaries = getCourseSummaries($courses);
            $totalWeeks = getTotalWeeks($courses);

            foreach ($courses as $course) {
              echo "<article class='{$course['card']}'>";
              echo "<img src='{$course['img_src']}' alt='{$course['img_alt']}'>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>{$course['id']}</span>{$course['question']}</p>";
              echo "  <h3>{$course['title']}</h3>";
              echo "  <p>{$course['description']}</p>";
              echo "  <a href='{$course['read_more']}' class='card-link'>Read more</a>";
              echo "</div>";
              echo "</article>"; 
            }
          ?>
        </div>
      </section>

      <section class="gallery-section" id="beginner">
        <h2>Beginner Courses</h2>
        <div class="gallery">
          <?php
            foreach ($beginnerCourses as $course) {
              echo "<article class='{$course['card']}'>";
              echo "<img src='{$course['img_src']}' alt='{$course['img_alt']}'>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>{$course['id']}</span>{$course['question']}</p>";
              echo "  <h3>{$course['title']}</h3>";
              echo "  <p>{$course['description']}</p>";
              echo "  <a href='{$course['read_more']}' class='card-link'>Read more</a>";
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
              echo "<img src='{$course['img_src']}' alt='{$course['img_alt']}'>";
              echo "<div class='card-body'>";
              echo "  <p class='card-meta'><span>{$course['id']}</span>{$course['question']}</p>";
              echo "  <h3>{$course['title']}</h3>";
              echo "  <p>{$course['description']}</p>";
              echo "  <a href='{$course['read_more']}' class='card-link'>Read more</a>";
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