<?php
$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';

if (is_customer_logged_in()) { redirect(BASE_URL . 'my-account.php'); }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        $error = 'Invalid session. Please try again.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        if ($email === '' || $password === '') {
            $error = 'Email and password are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address.';
        } else {
            $err = attempt_customer_login($email, $password);
            if ($err) { $error = $err; }
            else { flash('success','Welcome back!'); redirect(BASE_URL . 'my-account.php'); }
        }
    }
}
?>

<div class="container py-5" style="max-width: 480px;">
    <h1 class="section-title text-center mb-4">Login</h1>
    <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
    <?php endif; ?>
    <?php display_flash(); ?>
    <form method="POST" class="card p-4 border-0 shadow-sm">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="loginPw" class="form-control" required>
                <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#loginPw">
                    <i class="fas fa-eye"></i>
                </button>
            </div>
        </div>
        <button class="btn btn-gold w-100">Login</button>
        <p class="text-center small mt-3 mb-0">
            Don't have an account? <a href="<?= BASE_URL ?>register.php" style="color:var(--gold-dark)">Register</a>
        </p>
        <p class="text-center small mt-2 mb-0">
            Admin? <a href="<?= BASE_URL ?>admin/index.php" style="color:var(--gold-dark)">Sign in here</a>
        </p>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>