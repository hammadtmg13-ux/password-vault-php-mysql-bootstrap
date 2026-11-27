<?php
// SecureVault - Add, edit or favourite a password
require_once 'config.php';

// Toggle a favourite from the vault list
if (isset($_GET['action']) && $_GET['action'] === 'toggle_favourite' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if ($pdo) {
        try {
            $stmt = $pdo->prepare("UPDATE passwords SET is_favourite = 1 - is_favourite WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            // fall through, redirect anyway
        }
    }
    header('Location: vault.php?notice=Favourite updated.');
    exit;
}

$site = isset($_POST['site']) ? trim($_POST['site']) : '';
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? $_POST['password'] : '';
$category = isset($_POST['category']) ? $_POST['category'] : 'Other';
$notes = isset($_POST['notes']) ? trim($_POST['notes']) : '';
$isFav = isset($_POST['is_favourite']) ? 1 : 0;
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($site === '' || $username === '' || $password === '') {
    header('Location: vault.php?notice=Site, username and password are all required.');
    exit;
}

if (!in_array($category, $CATEGORIES, true)) {
    $category = 'Other';
}

$strength = securevault_strength($password);

if (!$pdo) {
    // No database connection: the demo vault keeps the sample data.
    header('Location: vault.php?notice=Database not connected, so this change was not saved. Import database.sql and check config.php.');
    exit;
}

try {
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE passwords SET site = ?, username = ?, password = ?, category = ?, notes = ?, is_favourite = ?, strength = ? WHERE id = ?");
        $stmt->execute([$site, $username, $password, $category, $notes, $isFav, $strength, $id]);
        $notice = 'Password updated.';
    } else {
        $stmt = $pdo->prepare("INSERT INTO passwords (site, username, password, category, notes, is_favourite, strength) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$site, $username, $password, $category, $notes, $isFav, $strength]);
        $notice = 'Password saved to your vault.';
    }
} catch (PDOException $e) {
    $notice = 'Could not save the password.';
}

header('Location: vault.php?notice=' . urlencode($notice));
exit;
