<?php
session_start();
require_once __DIR__ . '/../../../controllers/StudentFacultyController.php';

$ctrl = new StudentFacultyController();
$editItem = null;
$errors = $_SESSION['lostErrors'] ?? [];

if (isset($_GET['id'])) {
    // load the record being edited (controller sets $_SESSION['sf_editLost'])
    $ctrl->editLost((int)$_GET['id']);
    // optional: fetch row for prefill — you'd add a getLostItem($index) method
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($ctrl->saveLost()) {
        $_SESSION['lostMessage'] = $_SESSION['lostMessage'] ?? ['text'=>'Saved.','type'=>'success'];
        header('Location: index.php');
        exit;
    }
    // fall through to re-render with $errors
    $errors = $_SESSION['lostErrors'];
}

$pageTitle = isset($_GET['id']) ? 'Edit Lost Report' : 'New Lost Report';
$activeNav = 'lost';
require __DIR__ . '/../partials/header.php';
require __DIR__ . '/../partials/nav.php';
?>

<main class="container">
  <section class="page-section">
    <h2 class="page-title"><?= isset($_GET['id']) ? 'Edit Lost Report' : 'Report a Lost Item' ?></h2>

    <div class="card">
      <form method="post" action="">
        <fieldset>
          <legend>Lost Item Details</legend>
          <table class="form-table">
            <tr>
              <td><label for="lostItemName">Item name:</label></td>
              <td>
                <input type="text" id="lostItemName" name="lostItemName"
                       value="<?= htmlspecialchars($_POST['lostItemName'] ?? '') ?>">
                <span class="error"><?= $errors['lostItemName'] ?? '' ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="lostCategory">Category:</label></td>
              <td>
                <select id="lostCategory" name="lostCategory">
                  <option value="">-- Select Category --</option>
                  <?php foreach (['Electronics','Bags','ID Cards','Books','Keys','Clothing','Other'] as $c): ?>
                    <option value="<?= $c ?>" <?= ($_POST['lostCategory'] ?? '') === $c ? 'selected' : '' ?>><?= $c ?></option>
                  <?php endforeach; ?>
                </select>
                <span class="error"><?= $errors['lostCategory'] ?? '' ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="lostLocation">Where did you lose it?</label></td>
              <td>
                <input type="text" id="lostLocation" name="lostLocation"
                       value="<?= htmlspecialchars($_POST['lostLocation'] ?? '') ?>">
                <span class="error"><?= $errors['lostLocation'] ?? '' ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="lostDate">Date lost:</label></td>
              <td>
                <input type="date" id="lostDate" name="lostDate"
                       value="<?= htmlspecialchars($_POST['lostDate'] ?? '') ?>">
                <span class="error"><?= $errors['lostDate'] ?? '' ?></span>
              </td>
            </tr>
            <tr>
              <td><label for="lostDescription">Description:</label></td>
              <td>
                <textarea id="lostDescription" name="lostDescription" rows="4" cols="30"><?= htmlspecialchars($_POST['lostDescription'] ?? '') ?></textarea>
                <span class="error"><?= $errors['lostDescription'] ?? '' ?></span>
              </td>
            </tr>
          </table>
        </fieldset>

        <input type="submit" class="btn" value="<?= isset($_GET['id']) ? 'Update Report' : 'Submit Report' ?>">
        <a href="index.php" class="btn btn-secondary">Cancel</a>
      </form>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
