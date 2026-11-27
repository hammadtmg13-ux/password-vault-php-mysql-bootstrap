<?php
require_once 'config.php';

$all = securevault_all_passwords($pdo);
$total = count($all);
$weak = 0;
$favs = 0;
foreach ($all as $p) {
    if ($p['strength'] === 'Weak') $weak++;
    if (!empty($p['is_favourite'])) $favs++;
}
$categories = count($CATEGORIES);
$recent = array_slice($all, 0, 5);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SecureVault - Simple Password Vault</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">&#128274; SecureVault<span class="logo-dot">.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a class="nav-link active" href="index.php">Dashboard</a>
      <a class="nav-link" href="generate.php">Generator</a>
      <a class="nav-link" href="vault.php">My Vault</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row mb-4">
    <div class="col">
      <h1 class="fw-bold">Your passwords, locked away safe</h1>
      <p class="text-muted mb-0">One place for every login. Generate strong passwords, store them by category, and find any of them in seconds.</p>
    </div>
  </div>

  <div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $total ?></div><div class="stat-label">Passwords Saved</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value warn"><?= $weak ?></div><div class="stat-label">Weak Passwords</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $favs ?></div><div class="stat-label">Favourites</div></div></div>
    <div class="col-6 col-md-3"><div class="card stat-card p-3 text-center"><div class="stat-value"><?= $categories ?></div><div class="stat-label">Categories</div></div></div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h5 class="fw-bold mb-0">Recent Passwords</h5>
          <a href="vault.php" class="btn btn-outline-accent btn-sm">View vault</a>
        </div>
        <table class="table table-borderless mb-0">
          <thead><tr><th>Site</th><th>Username</th><th>Category</th><th>Strength</th></tr></thead>
          <tbody>
          <?php foreach ($recent as $r): ?>
            <tr>
              <td><span class="site-icon me-2"><?= htmlspecialchars(strtoupper(substr($r['site'], 0, 1))) ?></span><span class="fw-bold"><?= htmlspecialchars($r['site']) ?></span></td>
              <td class="text-muted"><?= htmlspecialchars($r['username']) ?></td>
              <td><span class="badge badge-cat"><?= htmlspecialchars($r['category']) ?></span></td>
              <td><span class="badge badge-strength-<?= strtolower($r['strength']) ?>"><?= htmlspecialchars($r['strength']) ?></span></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-3">Quick Generator</h5>
        <p class="text-muted">Need a fresh password right now? Generate a strong 16 character one in one click.</p>
        <div class="generated-box mb-3" id="quickPassword">Click generate to create a password</div>
        <div class="d-flex gap-2">
          <button type="button" class="btn btn-accent" id="quickGenerateBtn">Generate Password</button>
          <a href="generate.php" class="btn btn-outline-accent">Open full generator</a>
        </div>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4 mb-3">
        <h5 class="fw-bold mb-2"><span class="tip-icon">&#128161;</span> Security Tip</h5>
        <p class="text-muted mb-0">Never reuse a password. If one site leaks, every account sharing that password is at risk. Use the generator to give every login its own strong password, and change the weak ones first. Two weak passwords are waiting in your vault right now.</p>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-3">Vault Health</h5>
        <div class="d-flex justify-content-between small text-muted mb-1"><span>Strong passwords</span><span><?= $total - $weak ?> / <?= $total ?></span></div>
        <div class="progress mb-3" style="height: 10px; background: #2a3b5c; border-radius: 999px; overflow: hidden;">
          <div style="width: <?= $total > 0 ? round(($total - $weak) / $total * 100) : 0 ?>%; background: #10b981; height: 100%; border-radius: 999px;"></div>
        </div>
        <p class="text-muted mb-3"><?= $weak ?> weak password<?= $weak === 1 ? '' : 's' ?> need<?= $weak === 1 ? 's' : '' ?> replacing. Start with Facebook and Netflix.</p>
        <a href="generate.php" class="btn btn-accent w-100">Generate a Strong Password</a>
      </div>
    </div>
  </div>

  <footer class="text-center mt-5">SecureVault &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP &amp; MySQL</footer>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
