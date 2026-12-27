<?php
require 'session_config.php';
require 'auth_check.php';
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: adminIndex.php');
  exit;
}

$stmt = $pdo->prepare(
  'SELECT c.c_id, c.c_title, c.c_readMore, c.c_question, c.c_description,
          c.c_length, c.cat_id, c.res_id, r.img_src
   FROM wp_Course c
   INNER JOIN wp_Resource r ON c.res_id = r.res_id
   WHERE c.c_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
  exit('Record not found.');
}

$errors = [];
$title = $course['c_title'];
$question = $course['c_question'];
$description = $course['c_description'];
$readMore = $course['c_readMore'] ?? '';
$length = (int) $course['c_length'];
$catId = (int) $course['cat_id'];
$imgLink = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $question = trim($_POST['question'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $readMore = trim($_POST['read_more'] ?? '');
  $length = filter_var($_POST['length'] ?? '', FILTER_VALIDATE_INT);
  $catId = filter_var($_POST['cat_id'] ?? '', FILTER_VALIDATE_INT);
  $imgLink = trim($_POST['img_link'] ?? '');

  if ($title === '' || mb_strlen($title) > 100) {
    $errors[] = 'Title is required (maximum 100 characters).';
  }
  if ($question === '' || mb_strlen($question) > 255) {
    $errors[] = 'Question is required (maximum 255 characters).';
  }
  if ($description === '') {
    $errors[] = 'Description is required.';
  }
  if (mb_strlen($readMore) > 255) {
    $errors[] = 'Read more link is too long (maximum 255 characters).';
  }
  if ($length === false || $length < 1) {
    $errors[] = 'Length must be a whole number of weeks, 1 or more.';
  }

  if ($catId === false || $catId < 1) {
    $errors[] = 'Please choose a level.';
  } else {
    $check = $pdo->prepare('SELECT COUNT(*) FROM wp_Category WHERE cat_id = :id');
    $check->execute(['id' => $catId]);
    if (!$check->fetchColumn()) {
      $errors[] = 'Please choose an existing level.';
    }
  }

  $maxSize = 2 * 1024 * 1024; // 2 MB
  $allowed = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
  ];
  $newImg = null;       // stays null = keep the current image
  $uploadedPath = null;
  $mime = null;
  $file = $_FILES['file'] ?? null;

  // The pasted link: only http or https, max 255 characters
  if ($imgLink !== '') {
    $scheme = strtolower((string) parse_url($imgLink, PHP_URL_SCHEME));
    if (mb_strlen($imgLink) > 255
        || !filter_var($imgLink, FILTER_VALIDATE_URL)
        || !in_array($scheme, ['http', 'https'], true)) {
      $errors[] = 'The image link must start with http:// or https:// (maximum 255 characters).';
    }
  }

  if ($file !== null && $file['error'] !== UPLOAD_ERR_NO_FILE) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
      $errors[] = 'The upload failed. Please try again.';
    } elseif ($file['size'] > $maxSize) {
      $errors[] = 'File is too large (maximum 2 MB).';
    } else {
      $finfo = new finfo(FILEINFO_MIME_TYPE);
      $mime = $finfo->file($file['tmp_name']);
      if (!isset($allowed[$mime])) {
        $errors[] = 'Only JPG, PNG or WEBP images are allowed.';
        $mime = null;
      }
    }
  }

  if (!$errors && $mime !== null) {
    $newName = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
    $uploadedPath = __DIR__ . '/uploads/' . $newName;
    if (move_uploaded_file($file['tmp_name'], $uploadedPath)) {
      $newImg = 'uploads/' . $newName;
    } else {
      $errors[] = 'The image could not be saved.';
      $uploadedPath = null;
    }
  } elseif (!$errors && $imgLink !== '') {
    $newImg = $imgLink;
  }

  if (!$errors) {
    try {
      $pdo->beginTransaction();

      if ($newImg !== null) {
        $img = $pdo->prepare(
          'UPDATE wp_Resource SET img_src = :src WHERE res_id = :res'
        );
        $img->execute(['src' => $newImg, 'res' => $course['res_id']]);
      }

      $upd = $pdo->prepare(
        'UPDATE wp_Course
         SET c_title = :title, c_readMore = :readmore, c_question = :question,
             c_description = :description, c_length = :length, cat_id = :cat
         WHERE c_id = :id'
      );
      $upd->execute([
        'title' => $title,
        'readmore' => $readMore === '' ? null : $readMore,
        'question' => $question,
        'description' => $description,
        'length' => $length,
        'cat' => $catId,
        'id' => $id
      ]);

      $pdo->commit();

      // The save worked: remove the old uploaded file, if there was one
      $old = (string) ($course['img_src'] ?? '');
      if ($newImg !== null && strpos($old, 'uploads/') === 0) {
        $oldPath = __DIR__ . '/uploads/' . basename($old);
        if (is_file($oldPath)) {
          unlink($oldPath);
        }
      }

      header('Location: adminIndex.php');
      exit;
    } catch (PDOException $e) {
      $pdo->rollBack();
      if ($uploadedPath !== null && is_file($uploadedPath)) {
        unlink($uploadedPath);
      }
      error_log($e->getMessage());
      $errors[] = 'The course could not be saved. Please try again.';
    }
  }
}

$levels = $pdo->query(
  'SELECT cat_id, cat_level FROM wp_Category ORDER BY cat_id'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Course</title>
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
  <main class="form-page">
    <h1>Edit course</h1>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label for="title">Title</label>
      <input type="text" id="title" name="title"
             value="<?= htmlspecialchars($title) ?>">

      <label for="question">Question</label>
      <input type="text" id="question" name="question"
             value="<?= htmlspecialchars($question) ?>">

      <label for="description">Description</label>
      <textarea id="description" name="description"><?= htmlspecialchars($description) ?></textarea>

      <label for="read_more">Read more link (optional)</label>
      <input type="text" id="read_more" name="read_more"
             value="<?= htmlspecialchars($readMore) ?>">

      <label for="length">Length (weeks)</label>
      <input type="text" id="length" name="length"
             value="<?= htmlspecialchars((string) ($length === false ? '' : $length)) ?>">

      <label for="cat_id">Level</label>
      <select id="cat_id" name="cat_id">
        <option value="">-- Choose a level --</option>
        <?php foreach ($levels as $l): ?>
          <option value="<?= (int) $l['cat_id'] ?>"
            <?= (int) $l['cat_id'] === $catId ? 'selected' : '' ?>>
            <?= htmlspecialchars($l['cat_level']) ?>
          </option>
        <?php endforeach; ?>
      </select>

      <label for="file">Upload image (JPG, PNG or WEBP, maximum 2 MB)</label>
      <input type="file" id="file" name="file" accept="image/jpeg,image/png,image/webp">

      <label for="img_link">Or paste an image link (https://...)</label>
      <input type="text" id="img_link" name="img_link" value="<?= htmlspecialchars($imgLink ?? '') ?>">

      <button type="submit">Save changes</button>
      <a href="adminIndex.php">Cancel</a>
    </form>
  </main>
  <footer id="contact">
    <p>Kathmandu</p>
    <p class="footer-mail"><a href="#">slp@xyz.com</a></p>
    <small>Built for Enabling people to code.</small>
  </footer>
</body>
</html>