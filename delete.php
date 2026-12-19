<?php
require __DIR__ . '/connect.php';
require_once 'functions.php';

$id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
if ($id === false || $id < 1) {
  header('Location: index.php');
  exit;
}

$stmt = $pdo->prepare(
  'SELECT c_id, c_title, res_id FROM wp_Course WHERE c_id = :id'
);
$stmt->execute(['id' => $id]);
$course = $stmt->fetch();
if (!$course) {
  exit('Record not found.');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    $pdo->beginTransaction();

    $del = $pdo->prepare('DELETE FROM wp_Course WHERE c_id = :id');
    $del->execute(['id' => $id]);

    // remove the picture row too, but only if no other course uses it
    $delRes = $pdo->prepare(
      'DELETE FROM wp_Resource
       WHERE res_id = :res
         AND NOT EXISTS (SELECT 1 FROM wp_Course WHERE res_id = :res2)'
    );
    $delRes->execute([
      'res' => $course['res_id'],
      'res2' => $course['res_id']
    ]);

    $pdo->commit();
    header('Location: index.php');
    exit;
  } catch (PDOException $e) {
    $pdo->rollBack();
    error_log($e->getMessage());
    $error = 'This course could not be deleted. It may still be in use.';
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Delete Course</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <main class="form-page">
    <h1>Delete course</h1>

    <?php if ($error): ?>
      <ul class="errors">
        <li><?= htmlspecialchars($error) ?></li>
      </ul>
    <?php endif; ?>

    <form method="post">
      <p>Are you sure you want to delete
        <strong><?= htmlspecialchars($course['c_title']) ?></strong>?</p>
      <button type="submit">Yes, delete</button>
      <a href="index.php">Cancel</a>
    </form>
  </main>
</body>
</html>