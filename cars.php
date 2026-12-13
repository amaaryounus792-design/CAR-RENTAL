<?php
$pageTitle = 'All Cars';
require_once __DIR__ . '/includes/header.php';

// Build filters
$where  = ['c.deleted_at IS NULL'];
$params = [];

if (!empty($_GET['search'])) {
    $where[] = '(c.brand LIKE ? OR c.model LIKE ?)';
    $params[] = '%' . $_GET['search'] . '%';
    $params[] = '%' . $_GET['search'] . '%';
}
if (!empty($_GET['category'])) { $where[] = 'c.category_id = ?'; $params[] = (int)$_GET['category']; }
if (!empty($_GET['transmission'])) { $where[] = 'c.transmission = ?'; $params[] = $_GET['transmission']; }
if (!empty($_GET['fuel_type'])) { $where[] = 'c.fuel_type = ?'; $params[] = $_GET['fuel_type']; }
if (!empty($_GET['min_price'])) { $where[] = 'c.daily_price >= ?'; $params[] = (float)$_GET['min_price']; }
if (!empty($_GET['max_price'])) { $where[] = 'c.daily_price <= ?'; $params[] = (float)$_GET['max_price']; }
if (!empty($_GET['seats'])) { $where[] = 'c.seating_capacity >= ?'; $params[] = (int)$_GET['seats']; }
if (isset($_GET['available']) && $_GET['available'] === '1') { $where[] = "c.availability_status = 'available'"; }

// Date range availability filter
$dateFilterApplied = false;
if (!empty($_GET['pickup_date']) && !empty($_GET['return_date'])
    && $_GET['return_date'] > $_GET['pickup_date']) {
    $where[] = "c.id NOT IN (
        SELECT car_id FROM bookings
        WHERE booking_status IN ('pending','confirmed')
          AND NOT (return_date < ? OR pickup_date > ?)
    )";
    $params[] = $_GET['pickup_date'];
    $params[] = $_GET['return_date'];
    $dateFilterApplied = true;
}

// Sort
$sort = $_GET['sort'] ?? 'newest';
$orderBy = match ($sort) {
    'price_asc'  => 'c.daily_price ASC',
    'price_desc' => 'c.daily_price DESC',
    default      => 'c.created_at DESC',
};

// Pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 9;
[$offset, $limit] = paginate($page, $perPage);

$sqlBase = 'FROM cars c JOIN categories cat ON cat.id = c.category_id WHERE ' . implode(' AND ', $where);

$countStmt = db()->prepare("SELECT COUNT(*) $sqlBase");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

$dataStmt = db()->prepare("
    SELECT c.*, cat.category_name,
        (SELECT image_path FROM car_images WHERE car_id=c.id AND is_primary=1 LIMIT 1) AS primary_image
    $sqlBase ORDER BY $orderBy LIMIT $limit OFFSET $offset
");
$dataStmt->execute($params);
$cars = $dataStmt->fetchAll();

$categories = db()->query("SELECT * FROM categories WHERE status='active' ORDER BY id")->fetchAll();
$totalPages = max(1, (int)ceil($total / $perPage));
?>

<div class="container py-5">
    <h1 class="section-title mb-4">Available Cars</h1>

    <form method="GET" class="row g-2 mb-4 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="search" class="form-control" value="<?= e($_GET['search'] ?? '') ?>" placeholder="Brand or model">
        </div>
        <div class="col-md-2">
            <label class="form-label">Category</label>
            <select name="category" class="form-select">
                <option value="">All</option>
                <?php foreach ($categories as $c): ?>
                    <option value="<?= $c['id'] ?>" <?= ($_GET['category'] ?? '') == $c['id'] ? 'selected' : '' ?>>
                        <?= e($c['category_name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Transmission</label>
            <select name="transmission" class="form-select">
                <option value="">Any</option>
                <?php foreach (['Manual','Automatic'] as $t): ?>
                    <option value="<?= $t ?>" <?= ($_GET['transmission'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Fuel</label>
            <select name="fuel_type" class="form-select">
                <option value="">Any</option>
                <?php foreach (['Petrol','Diesel','Hybrid','Electric','CNG'] as $f): ?>
                    <option value="<?= $f ?>" <?= ($_GET['fuel_type'] ?? '') === $f ? 'selected' : '' ?>><?= $f ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Sort</label>
            <select name="sort" class="form-select">
                <option value="newest" <?= $sort==='newest'?'selected':'' ?>>Newest</option>
                <option value="price_asc" <?= $sort==='price_asc'?'selected':'' ?>>Price Low→High</option>
                <option value="price_desc" <?= $sort==='price_desc'?'selected':'' ?>>Price High→Low</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Pickup Date</label>
            <input type="date" name="pickup_date" class="form-control" value="<?= e($_GET['pickup_date'] ?? '') ?>">
        </div>
        <div class="col-md-3">
            <label class="form-label">Return Date</label>
            <input type="date" name="return_date" class="form-control" value="<?= e($_GET['return_date'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Min Price</label>
            <input type="number" name="min_price" class="form-control" value="<?= e($_GET['min_price'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label">Max Price</label>
            <input type="number" name="max_price" class="form-control" value="<?= e($_GET['max_price'] ?? '') ?>">
        </div>
        <div class="col-md-2">
            <button class="btn btn-gold w-100">Apply Filters</button>
        </div>
    </form>

    <?php if (empty($cars)): ?>
        <div class="empty-state"><i class="fas fa-search"></i><p>No cars match your filters.</p></div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($cars as $car) { include __DIR__ . '/includes/car-card.php'; } ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php for ($i = 1; $i <= $totalPages; $i++):
                        $q = $_GET; $q['page'] = $i; ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?<?= e(http_build_query($q)) ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>