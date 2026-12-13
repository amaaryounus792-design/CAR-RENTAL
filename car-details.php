<?php
$pageTitle = 'Car Details';
require_once __DIR__ . '/includes/header.php';

$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare("
    SELECT c.*, cat.category_name
    FROM cars c JOIN categories cat ON cat.id = c.category_id
    WHERE c.id = ? AND c.deleted_at IS NULL LIMIT 1
");
$stmt->execute([$id]);
$car = $stmt->fetch();

if (!$car) {
    flash('danger', 'Car not found.');
    redirect(BASE_URL . 'cars.php');
}

$imgStmt = db()->prepare("SELECT image_path FROM car_images WHERE car_id = ? ORDER BY is_primary DESC, id ASC");
$imgStmt->execute([$id]);
$images = $imgStmt->fetchAll();

$reviews = db()->prepare("
    SELECT r.*, u.full_name FROM reviews r JOIN users u ON u.id=r.user_id
    WHERE r.car_id=? AND r.status='approved' ORDER BY r.created_at DESC
");
$reviews->execute([$id]);
$reviews = $reviews->fetchAll();
?>

<div class="container py-5">
    <a href="<?= BASE_URL ?>cars.php" class="text-muted mb-3 d-inline-block"><i class="fas fa-arrow-left me-1"></i>Back to cars</a>
    <div class="row g-4">
        <div class="col-lg-7">
            <?php if (empty($images)): ?>
                <img id="galleryMain" class="car-gallery-main" src="<?= BASE_URL ?>assets/images/car-placeholder.svg" alt="">
            <?php else: ?>
                <img id="galleryMain" class="car-gallery-main" src="<?= BASE_URL . e($images[0]['image_path']) ?>" alt="">
                <?php if (count($images) > 1): ?>
                    <div class="car-gallery-thumbs">
                        <?php foreach ($images as $i => $img): ?>
                            <img src="<?= BASE_URL . e($img['image_path']) ?>"
                                 data-full="<?= BASE_URL . e($img['image_path']) ?>"
                                 class="<?= $i === 0 ? 'active' : '' ?>" alt="">
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <h2 class="mt-4"><?= e($car['brand'].' '.$car['model']) ?> <span class="text-muted fs-6">(<?= e($car['year']) ?>)</span></h2>
            <p class="text-muted"><?= e($car['description']) ?></p>

            <h5 class="mt-4">Specifications</h5>
            <ul class="spec-list">
                <li><span class="spec-label">Category</span><span><?= e($car['category_name']) ?></span></li>
                <li><span class="spec-label">Transmission</span><span><?= e($car['transmission']) ?></span></li>
                <li><span class="spec-label">Fuel Type</span><span><?= e($car['fuel_type']) ?></span></li>
                <li><span class="spec-label">Engine</span><span><?= e($car['engine_capacity']) ?></span></li>
                <li><span class="spec-label">Seats</span><span><?= e($car['seating_capacity']) ?></span></li>
                <li><span class="spec-label">Color</span><span><?= e($car['color']) ?></span></li>
                <li><span class="spec-label">Mileage</span><span><?= e($car['mileage']) ?></span></li>
                <li><span class="spec-label">Air Conditioning</span><span><?= $car['air_conditioning'] ? 'Yes' : 'No' ?></span></li>
            </ul>
        </div>

        <div class="col-lg-5">
            <div class="price-box">
                <div class="mb-1 small text-white-50">Starting from</div>
                <div class="price-value">PKR <?= number_format((float)$car['daily_price']) ?> <span class="fs-6 text-white-50">/day</span></div>
                <div class="mt-3" id="estimateBox"><em>Select dates to see estimated cost.</em></div>
            </div>

            <form method="POST" action="<?= BASE_URL ?>booking.php" class="mt-3">
                <?= csrf_field() ?>
                <input type="hidden" name="car_id" value="<?= $car['id'] ?>">
                <input type="hidden" id="dailyRate" data-rate="<?= e($car['daily_price']) ?>">
                <input type="hidden" id="driverCharge" value="<?= e($car['driver_charge']) ?>">
                <input type="hidden" id="securityDeposit" value="<?= e($car['security_deposit']) ?>">

                <div class="mb-3">
                    <label class="form-label">Pickup Date</label>
                    <input type="date" name="pickup_date" class="form-control calc-trigger" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Return Date</label>
                    <input type="date" name="return_date" class="form-control calc-trigger" min="<?= date('Y-m-d') ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Pickup Location</label>
                    <input type="text" name="pickup_location" class="form-control" maxlength="150" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Return Location</label>
                    <input type="text" name="return_location" class="form-control" maxlength="150" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Rental Type</label>
                    <select name="rental_type" class="form-select calc-trigger">
                        <?php if ($car['self_drive_enabled']): ?><option value="self_drive">Self-drive</option><?php endif; ?>
                        <?php if ($car['with_driver_enabled']): ?><option value="with_driver">With Driver (+PKR <?= number_format((float)$car['driver_charge']) ?>/day)</option><?php endif; ?>
                    </select>
                </div>
                <button class="btn btn-gold w-100 btn-lg" <?= $car['availability_status'] !== 'available' ? 'disabled' : '' ?>>
                    Book Now
                </button>
                <?php if ($car['availability_status'] !== 'available'): ?>
                    <p class="text-danger small mt-2 mb-0">This car is currently unavailable.</p>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <!-- Reviews -->
    <div class="mt-5">
        <h4>Customer Reviews</h4>
        <?php if (empty($reviews)): ?>
            <p class="text-muted">No reviews yet for this car.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($reviews as $r): ?>
                    <div class="col-md-6">
                        <div class="review-card">
                            <div class="review-stars">
                                <?php for ($i=1;$i<=5;$i++): ?>
                                    <i class="fas fa-star" style="<?= $i <= $r['rating'] ? '' : 'opacity:.2' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-2"><?= e($r['comment']) ?></p>
                            <div class="review-author small">— <?= e($r['full_name']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>