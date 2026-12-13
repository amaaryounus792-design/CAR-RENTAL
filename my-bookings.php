<?php
$pageTitle = 'My Bookings';
require_once __DIR__ . '/includes/header.php';
require_customer();

$userId = current_user_id();

// Cancel booking action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {
    if (!verify_csrf()) { flash('danger','Invalid session.'); }
    else {
        $bid = (int)($_POST['booking_id'] ?? 0);
        $stmt = db()->prepare("SELECT * FROM bookings WHERE id=? AND user_id=? LIMIT 1");
        $stmt->execute([$bid, $userId]);
        $b = $stmt->fetch();
        if ($b && in_array($b['booking_status'], ['pending','confirmed'], true)) {
            db()->prepare("UPDATE bookings SET booking_status='cancelled', cancellation_reason=? WHERE id=?")
                ->execute(['Cancelled by customer', $bid]);
            db()->prepare("INSERT INTO booking_status_history (booking_id, old_status, new_status, changed_by, notes)
                          VALUES (?,?,?,?,?)")
                ->execute([$bid, $b['booking_status'], 'cancelled', $userId, 'Customer cancelled']);
            flash('success','Booking cancelled.');
        } else {
            flash('danger','This booking cannot be cancelled.');
        }
    }
    redirect(BASE_URL . 'my-bookings.php');
}

$stmt = db()->prepare("
    SELECT b.*, c.brand, c.model,
        (SELECT image_path FROM car_images WHERE car_id = c.id AND is_primary=1 LIMIT 1) AS primary_image
    FROM bookings b JOIN cars c ON c.id = b.car_id
    WHERE b.user_id = ? ORDER BY b.created_at DESC
");
$stmt->execute([$userId]);
$bookings = $stmt->fetchAll();
?>

<div class="container py-5">
    <h1 class="section-title mb-4">My Bookings</h1>
    <?php display_flash(); ?>

    <?php if (empty($bookings)): ?>
        <div class="empty-state"><i class="fas fa-calendar"></i><p>You have no bookings yet.</p>
            <a href="<?= BASE_URL ?>cars.php" class="btn btn-gold mt-2">Browse Cars</a></div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Car</th>
                        <th>Pickup</th>
                        <th>Return</th>
                        <th>Days</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($bookings as $b): ?>
                    <tr>
                        <td><code><?= e($b['booking_reference']) ?></code></td>
                        <td><?= e($b['brand'].' '.$b['model']) ?></td>
                        <td><?= e(date('d M Y', strtotime($b['pickup_date']))) ?></td>
                        <td><?= e(date('d M Y', strtotime($b['return_date']))) ?></td>
                        <td><?= (int)$b['rental_days'] ?></td>
                        <td>PKR <?= number_format((float)$b['total_amount']) ?></td>
                        <td>
                            <span class="status-badge badge-status-<?= e($b['booking_status']) ?>">
                                <?= e($b['booking_status']) ?>
                            </span>
                        </td>
                        <td>
                            <?php if (in_array($b['booking_status'], ['pending','confirmed'])): ?>
                                <form method="POST" class="d-inline">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="cancel">
                                    <input type="hidden" name="booking_id" value="<?= $b['id'] ?>">
                                    <button class="btn btn-sm btn-outline-danger"
                                        data-confirm="Cancel this booking?">Cancel</button>
                                </form>
                            <?php endif; ?>
                            <?php if ($b['booking_status'] === 'completed'): ?>
                                <a href="<?= BASE_URL ?>submit-review.php?booking_id=<?= $b['id'] ?>" class="btn btn-sm btn-gold">Review</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>