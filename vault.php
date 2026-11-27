<?php
require_once 'config.php';

$all = securevault_all_passwords($pdo);
$edit = null;
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    foreach ($all as $p) {
        if ((int)$p['id'] === $editId) { $edit = $p; break; }
    }
}
$notice = isset($_GET['notice']) ? $_GET['notice'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Vault - SecureVault</title>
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
  <div class="row mb-4">
    <div class="col">
      <h1 class="fw-bold">My Vault</h1>
      <p class="text-muted mb-0"><?= count($all) ?> passwords saved. Search, filter, reveal, copy, favourite, edit or delete.</p>
    </div>
  </div>

  <?php if ($notice): ?>
    <div class="alert alert-success" role="alert"><?= htmlspecialchars($notice) ?></div>
  <?php endif; ?>

  <div class="card p-4 mb-3">
    <h5 class="fw-bold mb-3"><?= $edit ? 'Edit Password' : 'Add a Password' ?></h5>
    <form action="save_password.php" method="post">
      <?php if ($edit): ?><input type="hidden" name="id" value="<?= (int)$edit['id'] ?>"><?php endif; ?>
      <div class="row g-3">
        <div class="col-md-3">
          <label class="form-label">Site</label>
          <input type="text" name="site" class="form-control" placeholder="e.g. GitHub" value="<?= $edit ? htmlspecialchars($edit['site']) : '' ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" placeholder="e.g. hammad.dev" value="<?= $edit ? htmlspecialchars($edit['username']) : '' ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Password</label>
          <input type="text" name="password" class="form-control" placeholder="Password" value="<?= $edit ? htmlspecialchars($edit['password']) : '' ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Category</label>
          <select name="category" class="form-select">
            <?php foreach ($CATEGORIES as $c): ?>
              <option value="<?= $c ?>"<?= $edit && $edit['category'] === $c ? ' selected' : '' ?>><?= $c ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-9">
          <label class="form-label">Notes (optional)</label>
          <input type="text" name="notes" class="form-control" placeholder="Anything worth remembering" value="<?= $edit ? htmlspecialchars($edit['notes']) : '' ?>">
        </div>
        <div class="col-md-3 d-flex align-items-end">
          <div class="form-check mb-2">
            <input class="form-check-input" type="checkbox" name="is_favourite" value="1" id="vaultFav"<?= $edit && !empty($edit['is_favourite']) ? ' checked' : '' ?>>
            <label class="form-check-label" for="vaultFav">Favourite</label>
          </div>
        </div>
        <div class="col-12">
          <button type="submit" class="btn btn-accent"><?= $edit ? 'Save Changes' : 'Add to Vault' ?></button>
          <?php if ($edit): ?><a href="vault.php" class="btn btn-outline-light">Cancel</a><?php endif; ?>
        </div>
      </div>
    </form>
  </div>

  <div class="card p-4">
    <div class="row g-3 mb-3">
      <div class="col-md-8">
        <input type="text" id="vaultSearch" class="form-control" placeholder="Search by site or username...">
      </div>
      <div class="col-md-4">
        <select id="categoryFilter" class="form-select">
          <option value="">All categories</option>
          <?php foreach ($CATEGORIES as $c): ?>
            <option value="<?= $c ?>"><?= $c ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-borderless mb-0" id="vaultTable">
        <thead><tr><th>Site</th><th>Username</th><th>Password</th><th>Category</th><th>Strength</th><th>Fav</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($all as $p): ?>
          <tr data-site="<?= htmlspecialchars($p['site']) ?>" data-user="<?= htmlspecialchars($p['username']) ?>" data-category="<?= htmlspecialchars($p['category']) ?>">
            <td><span class="site-icon me-2"><?= htmlspecialchars(strtoupper(substr($p['site'], 0, 1))) ?></span><span class="fw-bold"><?= htmlspecialchars($p['site']) ?></span></td>
            <td class="text-muted"><?= htmlspecialchars($p['username']) ?></td>
            <td><span class="pw-value" id="pw-<?= (int)$p['id'] ?>" data-real="<?= htmlspecialchars($p['password']) ?>">&bull;&bull;&bull;&bull;&bull;&bull;&bull;&bull;</span></td>
            <td><span class="badge badge-cat"><?= htmlspecialchars($p['category']) ?></span></td>
            <td><span class="badge badge-strength-<?= strtolower($p['strength']) ?>"><?= htmlspecialchars($p['strength']) ?></span></td>
            <td>
              <a class="fav-btn<?= !empty($p['is_favourite']) ? ' active' : '' ?>" href="save_password.php?action=toggle_favourite&amp;id=<?= (int)$p['id'] ?>" data-fav-toggle title="Toggle favourite"><?= !empty($p['is_favourite']) ? '&#9733;' : '&#9734;' ?></a>
            </td>
            <td>
              <button type="button" class="icon-btn" data-toggle-pw="pw-<?= (int)$p['id'] ?>">Show</button>
              <button type="button" class="icon-btn" data-copy="<?= htmlspecialchars($p['password']) ?>">Copy</button>
              <a class="icon-btn" href="vault.php?edit=<?= (int)$p['id'] ?>">Edit</a>
              <a class="icon-btn danger" href="delete_password.php?id=<?= (int)$p['id'] ?>">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p class="text-muted text-center mb-0 mt-3" id="vaultEmpty" style="display: none;">No passwords match your search.</p>
  </div>

  <footer class="text-center mt-5">SecureVault &middot; Built by Hammad Khan &middot; HTML, CSS, JavaScript, Bootstrap, PHP &amp; MySQL</footer>
</div>
<script src="assets/js/script.js"></script>
</body>
</html>
