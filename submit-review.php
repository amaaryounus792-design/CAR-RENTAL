<?php
$pageTitle = 'Submit Review';
require_once __DIR__ . '/includes/header.php';
require_customer();

$bookingId = (int)($_GET['booking_id'] ?? 0);
$userId = current_user_id();

// Verify eligible completed booking
$stmt = db()->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? AND booking_status='completed' LIMIT 1");
$stmt->execute([$bookingId, $userId]);
$booking = $stmt->fetch();
if (!$booking) { flash('danger','You can only review completed bookings.'); redirect(BASE_URL . 'my-bookings.php'); }

// Prevent duplicate
$dup = db()->prepare("SELECT id FROM reviews WHERE booking_id=? LIMIT 1");
$dup->execute([$bookingId]);
if ($dup->fetch()) { flash('info','You already reviewed this booking.'); redirect(BASE_URL . 'my-bookings.php'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) { $errors[] = 'Invalid session.'; }
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($rating < 1 || $rating > 5) { $errors[] = 'Please select 1–5 stars.'; }
    if (mb_strlen($comment) < 5) { $errors[] = 'Please write a short comment.'; }

    if (!$errors) {
        db()->prepare("INSERT INTO reviews (user_id, car_id, booking_id, rating, comment, status) VALUES (?,?,?,?,?,'pending')")
            ->execute([$userId, $booking['car_id'], $bookingId, $rating, $comment]);
        flash('success','Thank you! Your review is pending approval.');
        redirect(BASE_URL . 'my-bookings.php');
    }
}
?>

<div class="container py-5" style="max-width:600px">
    <h1 class="section-title mb-4">Leave a Review</h1>
    <?php if ($errors): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="POST" class="card p-4 border-0 shadow-sm">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label">Rating</label>
            <select name="rating" class="form-select" required>
                <option value="5">★★★★★ Excellent</option>
                <option value="4">★★★★ Good</option>
                <option value="3">★★★ Average</option>
                <option value="2">★★ Poor</option>
                <option value="1">★ Terrible</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Comment</label>
            <textarea name="comment" class="form-control" rows="4" required></textarea>
        </div>
        <button class="btn btn-gold">Submit Review</button>
    </form>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>