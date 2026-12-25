<?php
require 'connect.php';

$error = '';
$username = '';
$address = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$username = trim($_POST['username'] ?? '');
	$password = $_POST['password'] ?? '';
	$address = trim($_POST['address'] ?? '');
	$phone = trim($_POST['phone'] ?? '');

	if ($username === '' || $password === '' || $address === '' || $phone === '') {
		$error = 'Please fill in all fields.';
	} elseif (mb_strlen($username) > 50 || mb_strlen($address) > 255) {
		$error = 'Username (maximum 50) or address (maximum 255) is too long.';
	} elseif (strlen($password) < 8) {
		$error = 'Password must be at least 8 characters.';
	} elseif (!preg_match('/^\d{10}$/', $phone)) {
		$error = 'Phone number must be exactly 10 digits.';
	} else {
		// username already taken?
		$stmt = $pdo->prepare('SELECT std_id FROM wp_Student WHERE std_name = ?');
		$stmt->execute([$username]);

		if ($stmt->fetch()) {
			$error = 'That username is already taken.';
		} else {
			// store only the hash, never the plain password
			$hash = password_hash($password, PASSWORD_DEFAULT);
			try {
				$stmt = $pdo->prepare(
					'INSERT INTO wp_Student (std_name, std_pass, std_address, std_phone_no)
					 VALUES (?, ?, ?, ?)'
				);
				$stmt->execute([$username, $hash, $address, $phone]);
				header('Location: login.php');
				exit;
			} catch (PDOException $e) {
				error_log($e->getMessage());
				$error = 'Could not create the account. Please try again.';
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Register</title>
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
      			<h1>Register</h1>
		        <p>Register to manage our selection of courses.</p>
   			</div>
     	</section>

		<?php if ($error): ?>
			<ul class="errors">
				<li><?= htmlspecialchars($error) ?></li>
			</ul>
		<?php endif; ?>

		<form method="post">
			<label for="username">Username</label>
			<input type="text" id="username" name="username"
			       value="<?= htmlspecialchars($username) ?>">

			<label for="password">Password (at least 8 characters)</label>
			<input type="password" id="password" name="password"><br><br>

			<button type="submit">Register</button>
			<a href="login.php">Already have an account? Login</a>
		</form>
	</main>
	<footer id="contact">
		<p>Kathmandu</p>
      	<p class="footer-mail"><a href="#">slp@xyz.com</a></p>
      	<small>Built for Enabling people to code.</small>
  	</footer>
</body>
</html>