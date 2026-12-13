<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
$adminTitle    = 'Settings';
$adminSubtitle = 'Update admin username and password';
$adminPage     = 'settings';
$msg = ''; $msgType = '';

$admin = $pdo->query("SELECT * FROM admin_users LIMIT 1")->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_username') {
        $newUser    = trim($_POST['username'] ?? '');
        $curPass    = $_POST['current_password'] ?? '';
        if (!$newUser) {
            $msg = 'Username cannot be empty.'; $msgType = 'danger';
        } elseif (!password_verify($curPass, $admin['password_hash'])) {
            $msg = 'Current password is incorrect.'; $msgType = 'danger';
        } else {
            $pdo->prepare("UPDATE admin_users SET username=? WHERE id=?")->execute([$newUser, $admin['id']]);
            $_SESSION['admin_user'] = $newUser;
            $admin['username'] = $newUser;
            $msg = 'Username updated.'; $msgType = 'success';
        }
    }

    if ($action === 'update_password') {
        $curPass  = $_POST['current_password'] ?? '';
        $newPass  = $_POST['new_password'] ?? '';
        $confPass = $_POST['confirm_password'] ?? '';
        if (!password_verify($curPass, $admin['password_hash'])) {
            $msg = 'Current password is incorrect.'; $msgType = 'danger';
        } elseif (strlen($newPass) < 6) {
            $msg = 'New password must be at least 6 characters.'; $msgType = 'danger';
        } elseif ($newPass !== $confPass) {
            $msg = 'New passwords do not match.'; $msgType = 'danger';
        } else {
            $hash = password_hash($newPass, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE admin_users SET password_hash=? WHERE id=?")->execute([$hash, $admin['id']]);
            $msg = 'Password updated.'; $msgType = 'success';
        }
    }
}

require __DIR__ . '/layout_top.php';
?>

<?php if ($msg): ?>
<div class="alert alert-<?= $msgType ?>" style="margin-bottom:1.5rem">
  <i class="fas fa-<?= $msgType==='success'?'check-circle':'exclamation-circle' ?>"></i> <?= htmlspecialchars($msg) ?>
</div>
<?php endif; ?>

<div class="two-col" style="align-items:start;max-width:860px">

  <!-- UPDATE USERNAME -->
  <div class="card">
    <div class="card-header"><h3><i class="fas fa-user" style="color:var(--gold);margin-right:.5rem"></i>Change Username</h3></div>
    <div class="card-body">
      <form method="POST" class="admin-form">
        <input type="hidden" name="action" value="update_username">
        <div class="form-group">
          <label>Current Username</label>
          <input type="text" value="<?= htmlspecialchars($admin['username']) ?>" disabled style="opacity:.5">
        </div>
        <div class="form-group">
          <label>New Username</label>
          <input type="text" name="username" required placeholder="Enter new username">
        </div>
        <div class="form-group">
          <label>Current Password <span style="color:var(--text-muted);font-size:.75rem">(to confirm)</span></label>
          <input type="password" name="current_password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-gold" style="width:100%">
          <i class="fas fa-save"></i> Update Username
        </button>
      </form>
    </div>
  </div>

  <!-- UPDATE PASSWORD -->
  <div class="card">
    <div class="card-header"><h3><i class="fas fa-lock" style="color:var(--gold);margin-right:.5rem"></i>Change Password</h3></div>
    <div class="card-body">
      <form method="POST" class="admin-form">
        <input type="hidden" name="action" value="update_password">
        <div class="form-group">
          <label>Current Password</label>
          <input type="password" name="current_password" required placeholder="••••••••">
        </div>
        <div class="form-group">
          <label>New Password <span style="color:var(--text-muted);font-size:.75rem">(min 6 chars)</span></label>
          <input type="password" name="new_password" required placeholder="••••••••">
        </div>
        <div class="form-group">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_password" required placeholder="••••••••">
        </div>
        <button type="submit" class="btn btn-gold" style="width:100%">
          <i class="fas fa-key"></i> Update Password
        </button>
      </form>
    </div>
  </div>

</div>

<?php require __DIR__ . '/layout_bottom.php'; ?>
