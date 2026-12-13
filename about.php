<?php
$pageTitle = 'About Us';
require_once __DIR__ . '/includes/header.php';
?>

<div class="container py-5">
    <h1 class="section-title text-center mb-2">About Us</h1>
    <p class="text-center text-muted mb-5">Get to know Elite Car Rental</p>

    <div class="row g-4 mb-5">
        <div class="col-lg-7">
            <div class="title-accent"></div>
            <h3>Our Story</h3>
            <p><?= nl2br(e(setting('about_content'))) ?></p>
        </div>
        <div class="col-lg-5">
            <div class="card p-4 border-0 shadow-sm">
                <h5 class="mb-3">Quick Facts</h5>
                <ul class="spec-list mb-0">
                    <li><span class="spec-label">Established</span><span>2015</span></li>
                    <li><span class="spec-label">Location</span><span>Lahore, Pakistan</span></li>
                    <li><span class="spec-label">Fleet</span><span>20+ Vehicles</span></li>
                    <li><span class="spec-label">Satisfaction</span><span>98%</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="feature-box h-100">
                <div class="icon-circle"><i class="fas fa-bullseye"></i></div>
                <h5>Our Mission</h5>
                <p class="text-muted mb-0"><?= e(setting('about_mission')) ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="feature-box h-100">
                <div class="icon-circle"><i class="fas fa-eye"></i></div>
                <h5>Our Vision</h5>
                <p class="text-muted mb-0"><?= e(setting('about_vision')) ?></p>
            </div>
        </div>
    </div>

    <h3 class="text-center mb-4">Our Services</h3>
    <div class="row g-4">
        <?php
        $services = [
            ['fa-car','Self-Drive Rentals','Rent a car and drive it yourself.'],
            ['fa-user-tie','With-Driver Rentals','Professional chauffeurs available.'],
            ['fa-calendar-alt','Long-Term Leases','Monthly plans for businesses and individuals.'],
            ['fa-plane','Airport Pickup','Convenient pickup at airports.'],
        ];
        foreach ($services as $s): ?>
            <div class="col-md-6 col-lg-3">
                <div class="feature-box h-100 text-center">
                    <div class="icon-circle mx-auto"><i class="fas <?= $s[0] ?>"></i></div>
                    <h6 class="mt-2"><?= e($s[1]) ?></h6>
                    <p class="text-muted small mb-0"><?= e($s[2]) ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>