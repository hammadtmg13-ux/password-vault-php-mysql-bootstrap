<?php
// SecureVault - Delete a password, with a confirmation step
require_once 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
$confirmed = isset($_POST['confirm']) && $_POST['confirm'] === 'yes';

if ($id <= 0) {
    header('Location: vault.php');
    exit;
}

// Fetch the entry so the confirmation page can name it
$entry = null;
if ($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM passwords WHERE id = ?");
        $stmt->execute([$id]);
        $entry = $stmt->fetch();
    } catch (PDOException $e) {
        $entry = null;
    }
}
if (!$entry) {
    foreach (securevault_sample_passwords() as $p) {
        if ((int)$p['id'] === $id) { $entry = $p; break; }
    }
}
if (!$entry) {
    header('Location: vault.php?notice=That password was not found.');
    exit;
}

if ($confirmed) {
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("DELETE FROM passwords WHERE id = ?");
            $stmt->execute([$id]);
            header('Location: vault.php?notice=Password deleted.');
            exit;
        } catch (PDOException $e) {
            header('Location: vault.php?notice=Could not delete the password.');
            exit;
        }
    }
    header('Location: vault.php?notice=Database not connected, so nothing was deleted.');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Delete Password - SecureVault</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">&#128274; SecureVault<span class="logo-dot">.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link" href="generate.php">Generator</a>
      <a class="nav-link active" href="vault.php">My Vault</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card p-4 text-center">
        <h4 class="fw-bold mb-3">Delete this password?</h4>
        <p class="text-muted">You are about to delete the saved password for:</p>
        <p class="fw-bold fs-5 mb-1"><?= htmlspecialchars($entry['site']) ?></p>
        <p class="text-muted mb-4"><?= htmlspecialchars($entry['username']) ?> &middot; <?= htmlspecialchars($entry['category']) ?></p>
        <p class="text-muted small">This cannot be undone. Make sure you have the password saved somewhere else first.</p>
        <form action="delete_password.php" method="post" class="d-flex gap-2 justify-content-center">
          <input type="hidden" name="id" value="<?= (int)$entry['id'] ?>">
          <input type="hidden" name="confirm" value="yes">
          <button type="submit" class="btn btn-danger">Yes, Delete It</button>
          <a href="vault.php" class="btn btn-outline-light">Cancel</a>
        </form>
      </div>
    </div>
  </div>
  <footer class="text-center mt-5">SecureVault &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP &amp; MySQL</footer>
</div>
</body>
</html>
