<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

// Featured cars
$featuredStmt = db()->prepare("
    SELECT c.*, cat.category_name,
        (SELECT image_path FROM car_images WHERE car_id = c.id AND is_primary = 1 LIMIT 1) AS primary_image
    FROM cars c
    JOIN categories cat ON cat.id = c.category_id
    WHERE c.featured = 1 AND c.deleted_at IS NULL AND c.availability_status = 'available'
    ORDER BY c.created_at DESC LIMIT " . (int)setting('featured_car_limit', '6'));
$featuredStmt->execute();
$featuredCars = $featuredStmt->fetchAll();

// Categories
$categories = db()->query("SELECT * FROM categories WHERE status='active' ORDER BY id")->fetchAll();

// Reviews
$reviews = db()->query("
    SELECT r.*, u.full_name
    FROM reviews r JOIN users u ON u.id = r.user_id
    WHERE r.status = 'approved'
    ORDER BY r.created_at DESC LIMIT 6
")->fetchAll();

// Statistics
$totalCars      = (int)db()->query("SELECT COUNT(*) FROM cars WHERE deleted_at IS NULL")->fetchColumn();
$totalCustomers = (int)db()->query("SELECT COUNT(*) FROM users WHERE role='customer'")->fetchColumn();
$completedBooks = (int)db()->query("SELECT COUNT(*) FROM bookings WHERE booking_status='completed'")->fetchColumn();
$availableCars  = (int)db()->query("SELECT COUNT(*) FROM cars WHERE deleted_at IS NULL AND availability_status='available'")->fetchColumn();
?>

<!-- HERO -->
<section class="hero">
    <div class="container">
        <h1><?= e(setting('hero_heading', 'Find Your Perfect Ride')) ?></h1>
        <p class="lead"><?= e(setting('hero_subheading')) ?></p>
        <div class="d-flex gap-2 flex-wrap mb-4">
            <a href="<?= BASE_URL ?>cars.php" class="btn btn-gold btn-lg"><?= e(setting('hero_primary_btn', 'Browse Cars')) ?></a>
            <a href="#searchForm" class="btn btn-outline-light btn-lg">Search Cars</a>
        </div>

        <!-- Booking search form -->
        <div class="search-card" id="searchForm">
            <form action="<?= BASE_URL ?>cars.php" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Category</label>
                        <select name="category" class="form-select">
                            <option value="">Any Category</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>"><?= e($cat['category_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Pickup Date</label>
                        <input type="date" name="pickup_date" class="form-control" min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Return Date</label>
                        <input type="date" name="return_date" class="form-control" min="<?= date('Y-m-d') ?>">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-gold w-100 btn-lg">Search</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- CATEGORIES -->
<section class="py-5">
    <div class="container">
        <div class="text-center">
            <div class="title-accent"></div>
            <h2 class="section-title">Browse by Category</h2>
            <p class="section-subtitle">Choose from our wide selection of vehicles</p>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-lg-3 col-md-4 col-6">
                    <a href="<?= BASE_URL ?>cars.php?category=<?= $cat['id'] ?>" class="category-tile">
                        <i class="fas fa-car"></i>
                        <h5><?= e($cat['category_name']) ?></h5>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- FEATURED CARS -->
<section class="py-5" style="background:var(--light-gray)">
    <div class="container">
        <div class="text-center">
            <div class="title-accent"></div>
            <h2 class="section-title">Featured Vehicles</h2>
            <p class="section-subtitle">Hand-picked premium cars for your journey</p>
        </div>
        <?php if (empty($featuredCars)): ?>
            <div class="empty-state">
                <i class="fas fa-car"></i>
                <p>No featured cars available at the moment.</p>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($featuredCars as $car): ?>
                    <?php include __DIR__ . '/includes/car-card.php'; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="text-center mt-4">
            <a href="<?= BASE_URL ?>cars.php" class="btn btn-dark-outline">View All Cars <i class="fas fa-arrow-right ms-1"></i></a>
        </div>
    </div>
</section>

<!-- WHY CHOOSE US -->
<section class="py-5">
    <div class="container">
        <div class="text-center">
            <div class="title-accent"></div>
            <h2 class="section-title">Why Choose Us?</h2>
            <p class="section-subtitle">Experience the best car rental service in Pakistan</p>
        </div>
        <div class="row g-4">
            <?php
            $features = [
                ['fa-tags','Affordable Pricing','Competitive rates with no hidden charges.'],
                ['fa-car','Premium Vehicles','Well-maintained, modern fleet for every need.'],
                ['fa-mouse-pointer','Easy Booking','Book online in minutes, hassle-free.'],
                ['fa-headset','Customer Support','24/7 assistance wherever you need.'],
                ['fa-shield-alt','Reliable Service','Trusted by thousands of happy customers.'],
                ['fa-clock','Flexible Rentals','Daily, weekly, and monthly plans available.'],
            ];
            foreach ($features as $f): ?>
                <div class="col-lg-4 col-md-6">
                    <div class="feature-box">
                        <div class="icon-circle"><i class="fas <?= $f[0] ?>"></i></div>
                        <h5><?= e($f[1]) ?></h5>
                        <p class="mb-0 small text-muted"><?= e($f[2]) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="py-5" style="background:var(--light-gray)">
    <div class="container">
        <div class="text-center">
            <div class="title-accent"></div>
            <h2 class="section-title">How It Works</h2>
            <p class="section-subtitle">Renting a car has never been easier</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-number">1</div>
                    <h5>Choose Your Car</h5>
                    <p class="text-muted small">Browse our fleet and find the perfect vehicle.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-number">2</div>
                    <h5>Book Your Vehicle</h5>
                    <p class="text-muted small">Fill in your details and confirm your booking.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-number">3</div>
                    <h5>Enjoy Your Journey</h5>
                    <p class="text-muted small">Pick up your car and hit the road!</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-section">
    <div class="container">
        <div class="row g-4">
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number"><?= $totalCars ?></div><div class="stat-label">Total Cars</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number"><?= $totalCustomers ?>+</div><div class="stat-label">Happy Customers</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number"><?= $completedBooks ?>+</div><div class="stat-label">Completed Bookings</div></div></div>
            <div class="col-6 col-md-3"><div class="stat-item"><div class="stat-number"><?= $availableCars ?></div><div class="stat-label">Available Vehicles</div></div></div>
        </div>
    </div>
</section>

<!-- REVIEWS -->
<section class="py-5">
    <div class="container">
        <div class="text-center">
            <div class="title-accent"></div>
            <h2 class="section-title">Customer Reviews</h2>
            <p class="section-subtitle">See what our customers say about us</p>
        </div>
        <?php if (empty($reviews)): ?>
            <div class="empty-state"><i class="fas fa-comments"></i><p>No reviews yet.</p></div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($reviews as $rev): ?>
                    <div class="col-lg-4 col-md-6">
                        <div class="review-card">
                            <div class="review-stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <i class="fas fa-star<?= $i <= $rev['rating'] ? '' : ' text-muted' ?>" style="<?= $i <= $rev['rating'] ? '' : 'opacity:.3' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p class="mb-2">"<?= e($rev['comment']) ?>"</p>
                            <div class="review-author">— <?= e($rev['full_name']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>