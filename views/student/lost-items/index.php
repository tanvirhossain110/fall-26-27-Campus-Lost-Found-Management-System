<?php
// $method = $_SERVER["REQUEST_METHOD"];
// The root front controller has already checked the signed-in role.
// require __DIR__ . "/../../layouts/module.php";

session_start();
require_once __DIR__ . '/../../../controllers/StudentFacultyController.php';
require_once __DIR__ . '/../../../controllers/CommonController.php';

$ctrl = new StudentFacultyController();
$lost  = $ctrl->renderLost();           // ['rows' => ..., 'count' => ...]

$pageTitle = 'Lost Item Report';
$activeNav = 'lost';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/nav.php';
?>

<main class="container">
  <section class="page-section">
    <h2 class="page-title">Lost Item Report</h2>
    <p class="page-subtitle">Report something you have lost on campus. The Lost &amp; Found Officer will match it with found items.</p>

    <div class="message"><?= $_SESSION['lostMessage']['text'] ?? '' ?></div>
    <?php unset($_SESSION['lostMessage']); ?>

    <div class="card">
      <div class="card-head">
        <h3>My lost reports</h3>
        <a href="form.php" class="btn">+ New Report</a>
      </div>

      <form class="search-bar" method="get" action="index.php">
        <input type="text" name="lostSearch"
               value="<?= htmlspecialchars($_GET['lostSearch'] ?? '') ?>"
               placeholder="Search by item, location or id...">
        <select name="lostStatusFilter" onchange="this.form.submit()">
          <?php foreach (['All','Open','Matched','Claimed'] as $s): ?>
            <option value="<?= $s ?>" <?= ($_GET['lostStatusFilter'] ?? 'All') === $s ? 'selected' : '' ?>>
              <?= $s === 'All' ? 'Any status' : $s ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>

      <p class="result-count"><?= htmlspecialchars($lost['count']) ?></p>

      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr><th>ID</th><th>Item</th><th>Category</th><th>Location</th><th>Date</th><th>Status</th><th>Actions</th></tr>
          </thead>
          <tbody><?= $lost['rows'] ?></tbody>
        </table>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
