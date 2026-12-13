<?php
$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';

if (is_customer_logged_in()) { redirect(BASE_URL . 'my-account.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[] = 'Invalid session.'; }

    $name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if ($name === '') { $errors[] = 'Full name is required.'; }
    if ($err = v_email($email)) { $errors[] = $err; }
    if ($err = v_phone($phone)) { $errors[] = $err; }
    if ($err = v_min_len($pass, 6)) { $errors[] = 'Password ' . $err; }
    if ($pass !== $confirm) { $errors[] = 'Passwords do not match.'; }

    if (!$errors) {
        [$ok, $res] = register_customer([
            'full_name' => $name, 'email' => $email, 'phone' => $phone, 'password' => $pass,
        ]);
        if ($ok) {
            flash('success','Registration successful. Please login.');
            redirect(BASE_URL . 'login.php');
        } else {
            $errors[] = $res;
        }
    }
}
?>

<div class="container py-5" style="max-width: 560px;">
    <h1 class="section-title text-center mb-4">Create Account</h1>
    <?php if ($errors): ?>
        <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="POST" class="card p-4 border-0 shadow-sm">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="full_name" class="form-control" required value="<?= e($_POST['full_name'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control" required value="<?= e($_POST['phone'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="6">
        </div>
        <button class="btn btn-gold w-100">Create Account</button>
        <p class="text-center small mt-3 mb-0">
            Already registered? <a href="<?= BASE_URL ?>login.php" style="color:var(--gold-dark)">Login</a>
        </p>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>