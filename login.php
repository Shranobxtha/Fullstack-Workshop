<?php 
require 'session_config.php';
require 'connect.php'; 

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
	// find the user
	$stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
	$stmt->execute([trim($_POST['username'] ?? '')]);
	$user = $stmt->fetch();
	// correct password? then log in
	if ($user && password_verify($_POST['password'] ?? '', $user['password'])) {
		session_regenerate_id(true);
		$_SESSION['user_id'] = $user['id'];
		$_SESSION['username'] = $user['username'];

		header('Location: adminIndex.php'); 
		exit;
	}
	$error = 'Incorrect username or password.';
}
?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Login</title>
	<link rel="stylesheet" href="style.css">
</head>
<body>
	<header class="site-header">
		<nav>
			<a href="index.php" class="logo">Student <span>Learning</span> <span>Platform</span></a>

			<ul class="nav-links">
				<li><a href="index.php/#popular">Courses</a></li>
				<li><a href="index.php/#video">Videos</a></li>
				<li><a href="index.php/#about">About Us</a></li>
			</ul>

			<ul class="nav-login">
				<li><a href="login.php" class="button" id="login">Login</a></li>
				<li><a href="register.php" class="button" id="SignUp">Sign Up</a></li>
			</ul>
		</nav>
	</header>
	<main class="form-page">
		<section class="hero">
			<figure>
				<img src="https://cdn.mos.cms.futurecdn.net/3eSHhTo4WUYwXJUpMCxEUo-1280-80.jpg.webp" alt="Coding">
				<figcaption>Learning to Code</figcaption>
			</figure>
			<div class="hero-text">
      			<p class="eyebrow">Coding is Fun!</p>
      			<h1>Login</h1>
		        <p>Login to manage our selection of courses.</p>
   			</div>
      </section>
		<?php if ($error): ?>
			<p><?= htmlspecialchars($error) ?></p>
		<?php endif; ?>

		<form method="post">
			Username: <input type="text" name="username" placeholder="Username">
			Password: &nbsp;<input type="password" name="password" placeholder="Password"><br>
			<button type="submit" class="button">Login</button><br>
			<a href="register.php">Don't have an account? Register</a>
		</form>
	</main>
	<footer id="contact">
		<p>Kathmandu</p>
      	<p class="footer-mail"><a href="#">slp@xyz.com</a></p>
      	<small>Built for Enabling people to code.</small>
  	</footer>
</body>
</html>