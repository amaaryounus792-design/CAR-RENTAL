<?php
$pageTitle = 'My Account';
require_once __DIR__ . '/includes/header.php';
require_customer();

$userId = current_user_id();
$userStmt = db()->prepare('SELECT * FROM users WHERE id = ? LIMIT 1');
$userStmt->execute([$userId]);
$user = $userStmt->fetch();

// Stats
$stats = db()->prepare("
    SELECT
        SUM(booking_status='pending') AS pending,
        SUM(booking_status='confirmed') AS confirmed,
        SUM(booking_status='completed') AS completed,
        COUNT(*) AS total
    FROM bookings WHERE user_id = ?
");
$stats->execute([$userId]);
$s = $stats->fetch() ?: ['pending'=>0,'confirmed'=>0,'completed'=>0,'total'=>0];

$error = $success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_profile') {
    if (!verify_csrf()) { $error = 'Invalid session.'; }
    else {
        $name = trim($_POST['full_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        if ($name === '' || $phone === '') { $error = 'Name and phone are required.'; }
        else {
            db()->prepare('UPDATE users SET full_name=?, phone=? WHERE id=?')
                ->execute([$name, $phone, $userId]);
            $_SESSION['user_name'] = $name;
            $success = 'Profile updated.';
            $userStmt->execute([$userId]);
            $user = $userStmt->fetch();
        }
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'change_password') {
    if (!verify_csrf()) { $error = 'Invalid session.'; }
    else {
        $current = $_POST['current_password'] ?? '';
        $new = $_POST['new_password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        if (!password_verify($current, $user['password'])) { $error = 'Current password is incorrect.'; }
        elseif (strlen($new) < 6) { $error = 'New password must be 6+ chars.'; }
        elseif ($new !== $confirm) { $error = 'Passwords do not match.'; }
        else {
            db()->prepare('UPDATE users SET password=? WHERE id=?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $userId]);
            $success = 'Password changed successfully.';
        }
    }
}
?>

<div class="container py-5">
    <h1 class="section-title mb-4">My Account</h1>
    <?php if ($error): ?><div class="alert alert-danger"><?= e($error) ?></div><?php endif; ?>
    <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
    <?php display_flash(); ?>

    <div class="row g-3 mb-4">
        <div class="col-md-3"><div class="card p-3 text-center"><div class="h3 mb-0"><?= (int)$s['total'] ?></div><small class="text-muted">Total Bookings</small></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><div class="h3 mb-0"><?= (int)$s['pending'] ?></div><small class="text-muted">Pending</small></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><div class="h3 mb-0"><?= (int)$s['confirmed'] ?></div><small class="text-muted">Confirmed</small></div></div>
        <div class="col-md-3"><div class="card p-3 text-center"><div class="h3 mb-0"><?= (int)$s['completed'] ?></div><small class="text-muted">Completed</small></div></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="mb-3">Profile Information</h5>
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_profile">
                    <div class="mb-3">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="full_name" class="form-control" required value="<?= e($user['full_name']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email (cannot change)</label>
                        <input type="email" class="form-control" disabled value="<?= e($user['email']) ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="phone" class="form-control" required value="<?= e($user['phone']) ?>">
                    </div>
                    <button class="btn btn-gold">Save Changes</button>
                </form>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="mb-3">Change Password</h5>
                <form method="POST">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="change_password">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required minlength="6">
                    </div>
                    <button class="btn btn-dark-outline">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>