<?php
require_once 'config.php';
$prefill_site = isset($_GET['site']) ? $_GET['site'] : '';
$prefill_pass = isset($_GET['password']) ? $_GET['password'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Generator - SecureVault</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">&#128274; SecureVault<span class="logo-dot">.</span></a>
    <div class="d-flex align-items-center gap-3">
      <a class="nav-link" href="index.php">Dashboard</a>
      <a class="nav-link active" href="generate.php">Generator</a>
      <a class="nav-link" href="vault.php">My Vault</a>
      <span class="avatar">HK</span>
      <span class="fw-bold">Hammad Khan</span>
    </div>
  </div>
</nav>

<div class="container py-4">
  <div class="row mb-4">
    <div class="col">
      <h1 class="fw-bold">Password Generator</h1>
      <p class="text-muted mb-0">Build a strong password in one click, check its strength, then save it straight to your vault.</p>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-lg-7">
      <div class="card p-4 mb-3">
        <h5 class="fw-bold mb-3">Your Generated Password</h5>
        <div class="generated-box mb-3" id="generatedPassword">Generating...</div>
        <div class="d-flex justify-content-between align-items-center mb-2">
          <span class="text-muted">Strength</span>
          <span class="strength-label weak" id="strengthLabel">Weak</span>
        </div>
        <div class="strength-meter mb-4"><div class="strength-fill" id="strengthFill" style="width: 25%"></div></div>
        <div class="d-flex gap-2 flex-wrap">
          <button type="button" class="btn btn-accent" id="generateBtn">Generate Again</button>
          <button type="button" class="btn btn-outline-accent" id="copyGeneratedBtn">Copy Password</button>
        </div>
      </div>

      <div class="card p-4">
        <h5 class="fw-bold mb-3">Save to Vault</h5>
        <form action="save_password.php" method="post" id="saveGeneratedForm">
          <input type="hidden" name="strength" id="generatedStrength" value="Strong">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Site</label>
              <input type="text" name="site" id="saveSite" class="form-control" placeholder="e.g. GitHub" value="<?= htmlspecialchars($prefill_site) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" placeholder="e.g. hammad.dev" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Password</label>
              <input type="text" name="password" id="savePassword" class="form-control" placeholder="Generated password" value="<?= htmlspecialchars($prefill_pass) ?>" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Category</label>
              <select name="category" class="form-select">
                <?php foreach ($CATEGORIES as $c): ?>
                  <option value="<?= $c ?>"><?= $c ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label">Notes (optional)</label>
              <input type="text" name="notes" class="form-control" placeholder="Anything worth remembering">
            </div>
            <div class="col-12">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="is_favourite" value="1" id="favCheck">
                <label class="form-check-label" for="favCheck">Mark as favourite</label>
              </div>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-accent" id="saveGeneratedBtn">Save to Vault</button>
            </div>
          </div>
        </form>
        <p class="text-muted small mt-3 mb-0">Tip: click "Generate Again" first, then press "Save to Vault" and the generated password is filled in for you. Or press "Copy Password" to use it elsewhere.</p>
      </div>
    </div>

    <div class="col-lg-5">
      <div class="card p-4">
        <h5 class="fw-bold mb-3">Generator Options</h5>
        <label class="form-label">Length: <span class="fw-bold" id="lengthValue">16</span> characters</label>
        <input type="range" class="form-range" min="8" max="32" value="16" id="lengthSlider">
        <div class="d-flex justify-content-between small text-muted mb-4"><span>8</span><span>32</span></div>

        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" id="optUpper" checked>
          <label class="form-check-label" for="optUpper">Uppercase letters (A-Z)</label>
        </div>
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" id="optLower" checked>
          <label class="form-check-label" for="optLower">Lowercase letters (a-z)</label>
        </div>
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" id="optNumbers" checked>
          <label class="form-check-label" for="optNumbers">Numbers (0-9)</label>
        </div>
        <div class="form-check form-switch mb-3">
          <input class="form-check-input" type="checkbox" id="optSymbols" checked>
          <label class="form-check-label" for="optSymbols">Symbols (!@#$...)</label>
        </div>

        <hr style="border-color: var(--card-border);">
        <h6 class="fw-bold">What makes a password strong?</h6>
        <ul class="text-muted small mb-0">
          <li>At least 12 characters long</li>
          <li>A mix of upper and lower case, numbers and symbols</li>
          <li>Different from every other password you use</li>
          <li>Nothing guessable, like your name or birthday</li>
        </ul>
      </div>
    </div>
  </div>

  <footer class="text-center mt-5">SecureVault &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP &amp; MySQL</footer>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
