<?php
require_once 'db.php';

// Fetch all skills from the database
$skills = [];
$filter = isset($_GET['category']) ? $_GET['category'] : 'all';

if ($filter === 'all') {
    $stmt = $pdo->query("SELECT * FROM skills ORDER BY earned_at DESC");
} else {
    $stmt = $pdo->prepare("SELECT * FROM skills WHERE category = ? ORDER BY earned_at DESC");
    $stmt->execute([$filter]);
}

$skills = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch categories for filter tabs
$categories = $pdo->query("SELECT DISTINCT category FROM skills ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

// Count totals for summary cards
$total      = $pdo->query("SELECT COUNT(*) FROM skills")->fetchColumn();
$web_count  = $pdo->query("SELECT COUNT(*) FROM skills WHERE category = 'Web'")->fetchColumn();
$data_count = $pdo->query("SELECT COUNT(*) FROM skills WHERE category = 'Data'")->fetchColumn();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Skill Tracker — ZamHack</title>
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
    <a href="submit.php" class="btn btn--primary">+ Add Skill</a>
  </nav>

  <!-- ── MAIN ── -->
  <main class="container">

    <!-- Summary cards -->
    <section class="summary-grid">
      <div class="card card--stat">
        <p class="stat__label">Total Skills</p>
        <p class="stat__value"><?= $total ?></p>
      </div>
      <div class="card card--stat">
        <p class="stat__label">Web Skills</p>
        <p class="stat__value"><?= $web_count ?></p>
      </div>
      <div class="card card--stat">
        <p class="stat__label">Data Skills</p>
        <p class="stat__value"><?= $data_count ?></p>
      </div>
      <div class="card card--stat">
        <p class="stat__label">Challenges Done</p>
        <p class="stat__value"><?= $pdo->query("SELECT COUNT(DISTINCT challenge_name) FROM skills")->fetchColumn() ?></p>
      </div>
    </section>

    <!-- Filter tabs -->
    <div class="filter-bar">
      <a href="?category=all"
         class="filter-tab <?= $filter === 'all' ? 'filter-tab--active' : '' ?>">
        All
      </a>
      <?php foreach ($categories as $cat): ?>
        <a href="?category=<?= htmlspecialchars($cat) ?>"
           class="filter-tab <?= $filter === $cat ? 'filter-tab--active' : '' ?>">
          <?= htmlspecialchars($cat) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Skills table -->
    <?php if (empty($skills)): ?>
      <div class="empty-state">
        <p>No skills found. <a href="submit.php">Add your first skill →</a></p>
      </div>
    <?php else: ?>
      <div class="table-wrapper">
        <table class="skills-table">
          <thead>
            <tr>
              <th>#</th>
              <th>Skill</th>
              <th>Category</th>
              <th>Challenge</th>
              <th>Level</th>
              <th>Earned</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($skills as $i => $skill): ?>
            <tr>
              <td class="td--muted"><?= $i + 1 ?></td>
              <td class="td--bold"><?= htmlspecialchars($skill['name']) ?></td>
              <td>
                <span class="badge badge--<?= strtolower($skill['category']) ?>">
                  <?= htmlspecialchars($skill['category']) ?>
                </span>
              </td>
              <td><?= htmlspecialchars($skill['challenge_name']) ?></td>
              <td>
                <span class="level level--<?= strtolower($skill['level']) ?>">
                  <?= htmlspecialchars($skill['level']) ?>
                </span>
              </td>
              <td class="td--muted">
                <?= date('M j, Y', strtotime($skill['earned_at'])) ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

  </main>

  <footer class="footer">
    <p>Built for <a href="https://zamhack.vercel.app" target="_blank">ZamHack</a> Web Dev Sprint 2025 · Team ByteBuilders</p>
  </footer>

</body>
</html>
