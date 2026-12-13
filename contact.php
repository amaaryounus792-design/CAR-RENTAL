<?php
$pageTitle = 'Contact Us';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/validation.php';

$errors = []; $success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[] = 'Invalid session.'; }
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') { $errors[] = 'Name is required.'; }
    if ($err = v_email($email)) { $errors[] = $err; }
    if ($subject === '') { $errors[] = 'Subject is required.'; }
    if (mb_strlen($message) < 10) { $errors[] = 'Message too short.'; }

    if (!$errors) {
        db()->prepare("INSERT INTO contact_messages (name,email,phone,subject,message) VALUES (?,?,?,?,?)")
            ->execute([$name, $email, $phone, $subject, $message]);
        $success = 'Thank you! Your message has been sent. We will respond shortly.';
        $_POST = [];
    }
}
?>

<div class="container py-5">
    <h1 class="section-title text-center mb-2">Contact Us</h1>
    <p class="text-center text-muted mb-5">We'd love to hear from you</p>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm h-100">
                <h5 class="mb-3">Get in Touch</h5>
                <p class="mb-2"><i class="fas fa-map-marker-alt me-2" style="color:var(--gold-dark)"></i><?= e(setting('contact_address')) ?></p>
                <p class="mb-2"><i class="fas fa-phone me-2" style="color:var(--gold-dark)"></i><?= e(setting('contact_phone')) ?></p>
                <p class="mb-2"><i class="fas fa-envelope me-2" style="color:var(--gold-dark)"></i><?= e(setting('contact_email')) ?></p>
                <p class="mb-0"><i class="fas fa-clock me-2" style="color:var(--gold-dark)"></i><?= e(setting('business_hours')) ?></p>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card p-4 border-0 shadow-sm">
                <?php if ($success): ?><div class="alert alert-success"><?= e($success) ?></div><?php endif; ?>
                <?php if ($errors): ?>
                    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $er): ?><li><?= e($er) ?></li><?php endforeach; ?></ul></div>
                <?php endif; ?>
                <form method="POST">
                    <?= csrf_field() ?>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Name *</label>
                            <input type="text" name="name" class="form-control" required value="<?= e($_POST['name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" name="email" class="form-control" required value="<?= e($_POST['email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone</label>
                            <input type="tel" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Subject *</label>
                            <input type="text" name="subject" class="form-control" required value="<?= e($_POST['subject'] ?? '') ?>">
                        </div>
                        <div class="col-12">
                            <label class="form-label">Message *</label>
                            <textarea name="message" class="form-control" rows="5" required><?= e($_POST['message'] ?? '') ?></textarea>
                        </div>
                    </div>
                    <button class="btn btn-gold mt-3">Send Message</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>