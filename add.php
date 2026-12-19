<?php
require __DIR__ . '/connect.php';
require_once 'functions.php';

$errors = [];
$title = '';
$question = '';
$description = '';
$readMore = '';
$length = '';
$catId = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = trim($_POST['title'] ?? '');
  $question = trim($_POST['question'] ?? '');
  $description = trim($_POST['description'] ?? '');
  $readMore = trim($_POST['read_more'] ?? '');
  $length = filter_var($_POST['length'] ?? '', FILTER_VALIDATE_INT);
  $catId = filter_var($_POST['cat_id'] ?? '', FILTER_VALIDATE_INT);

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

  if (!$errors) {
    try {
      $pdo->beginTransaction();

      $res = $pdo->prepare(
        'INSERT INTO wp_Resource (img_src, img_alt, card_type)
         VALUES (NULL, :alt, :card)'
      );
      $res->execute([
        'alt' => mb_substr($title . ' logo', 0, 50),
        'card' => 'card'
      ]);
      $resId = (int) $pdo->lastInsertId();

      $course = $pdo->prepare(
        'INSERT INTO wp_Course
           (c_title, c_readMore, c_question, c_description, c_length, cat_id, res_id)
         VALUES (:title, :readmore, :question, :description, :length, :cat, :res)'
      );
      $course->execute([
        'title' => $title,
        'readmore' => $readMore === '' ? null : $readMore,
        'question' => $question,
        'description' => $description,
        'length' => $length,
        'cat' => $catId,
        'res' => $resId
      ]);

      $pdo->commit();
      header('Location: index.php');
      exit;
    } catch (PDOException $e) {
      $pdo->rollBack();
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
  <title>Add Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="form-page">
    <h1>Add course</h1>

    <?php if ($errors): ?>
      <ul class="errors">
        <?php foreach ($errors as $error): ?>
          <li><?= htmlspecialchars($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>

    <form method="post">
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

      <button type="submit">Add course</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
</body>
</html>