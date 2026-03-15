<?php
require_once 'db.php';

$errors  = [];
$success = false;

// ── Handle POST ──────────────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name           = trim($_POST['name'] ?? '');
    $category       = trim($_POST['category'] ?? '');
    $challenge_name = trim($_POST['challenge_name'] ?? '');
    $level          = trim($_POST['level'] ?? '');

    // Validation
    if ($name === '')           $errors[] = 'Skill name is required.';
    if ($category === '')       $errors[] = 'Category is required.';
    if ($challenge_name === '') $errors[] = 'Challenge name is required.';
    if ($level === '')          $errors[] = 'Level is required.';

    $allowed_categories = ['Web', 'Mobile', 'Data', 'Design', 'Other'];
    $allowed_levels     = ['Beginner', 'Intermediate', 'Advanced'];

    if (!in_array($category, $allowed_categories)) $errors[] = 'Invalid category.';
    if (!in_array($level, $allowed_levels))         $errors[] = 'Invalid level.';

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            "INSERT INTO skills (name, category, challenge_name, level, earned_at)
             VALUES (:name, :category, :challenge_name, :level, NOW())"
        );
        $stmt->execute([
            ':name'           => $name,
            ':category'       => $category,
            ':challenge_name' => $challenge_name,
            ':level'          => $level,
        ]);
        $success = true;
    }
}

$categories = ['Web', 'Mobile', 'Data', 'Design', 'Other'];
$levels     = ['Beginner', 'Intermediate', 'Advanced'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Add Skill — ZamHack</title>
  <link rel="stylesheet" href="../css/styles.css" />
  <link rel="stylesheet" href="../css/responsive.css" />
</head>
<body>

  <!-- ── NAVBAR ── -->
  <nav class="navbar">
    <div class="navbar__brand">
      <span class="navbar__logo">Z</span>
      <span class="navbar__name">ZamHack <span class="navbar__sub">Skill Tracker</span></span>
    </div>
    <a href="index.php" class="btn btn--ghost">← Back to Dashboard</a>
  </nav>

  <main class="container container--narrow">

    <div class="card" style="margin-top: 2rem;">
      <h1 class="form__title">Add a New Skill</h1>
      <p class="form__subtitle">Record a skill you earned from a ZamHack challenge.</p>

      <!-- Success message -->
      <?php if ($success): ?>
        <div class="alert alert--success">
          Skill added successfully! <a href="index.php">View your dashboard →</a>
        </div>
      <?php endif; ?>

      <!-- Error messages -->
      <?php if (!empty($errors)): ?>
        <div class="alert alert--error">
          <ul style="margin:0; padding-left:1.2rem;">
            <?php foreach ($errors as $error): ?>
              <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <!-- Form -->
      <form method="POST" action="submit.php" class="skill-form">

        <div class="form__group">
          <label class="form__label" for="name">Skill Name <span class="required">*</span></label>
          <input
            class="form__input"
            type="text"
            id="name"
            name="name"
            placeholder="e.g. PHP, MySQL, Responsive Design"
            value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
            required
          />
        </div>

        <div class="form__row">
          <div class="form__group">
            <label class="form__label" for="category">Category <span class="required">*</span></label>
            <select class="form__select" id="category" name="category" required>
              <option value="">Select category</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?= $cat ?>"
                  <?= (($_POST['category'] ?? '') === $cat) ? 'selected' : '' ?>>
                  <?= $cat ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form__group">
            <label class="form__label" for="level">Level <span class="required">*</span></label>
            <select class="form__select" id="level" name="level" required>
              <option value="">Select level</option>
              <?php foreach ($levels as $lvl): ?>
                <option value="<?= $lvl ?>"
                  <?= (($_POST['level'] ?? '') === $lvl) ? 'selected' : '' ?>>
                  <?= $lvl ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>

        <div class="form__group">
          <label class="form__label" for="challenge_name">Challenge Name <span class="required">*</span></label>
          <input
            class="form__input"
            type="text"
            id="challenge_name"
            name="challenge_name"
            placeholder="e.g. Web Dev Sprint 2025"
            value="<?= htmlspecialchars($_POST['challenge_name'] ?? '') ?>"
            required
          />
        </div>

        <div class="form__actions">
          <a href="index.php" class="btn btn--ghost">Cancel</a>
          <button type="submit" class="btn btn--primary">Save Skill</button>
        </div>

      </form>
    </div>

  </main>

  <footer class="footer">
    <p>Built for <a href="https://zamhack.vercel.app" target="_blank">ZamHack</a> Web Dev Sprint 2025 · Team ByteBuilders</p>
  </footer>

</body>
</html>
