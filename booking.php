<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';

require_customer();

$carId = (int)($_POST['car_id'] ?? 0);
$detailsUrl = BASE_URL . 'car-details.php?id=' . $carId;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    flash('warning', 'Choose a car and dates to make a booking.');
    redirect(BASE_URL . 'cars.php');
}

if (!verify_csrf()) {
    flash('danger', 'Your session expired. Please try again.');
    redirect($detailsUrl);
}

$pickup = trim($_POST['pickup_date'] ?? '');
$return = trim($_POST['return_date'] ?? '');
$pickupLocation = trim($_POST['pickup_location'] ?? '');
$returnLocation = trim($_POST['return_location'] ?? '');
$rentalType = $_POST['rental_type'] ?? '';
$dateError = v_date_range($pickup, $return);

if ($carId <= 0 || $dateError !== null || $pickupLocation === '' || $returnLocation === ''
    || mb_strlen($pickupLocation) > 150 || mb_strlen($returnLocation) > 150) {
    flash('danger', $dateError ?? 'Enter valid pickup and return locations.');
    redirect($detailsUrl);
}

$pdo = db();
try {
    $pdo->beginTransaction();
    $carStmt = $pdo->prepare('SELECT * FROM cars WHERE id = ? AND deleted_at IS NULL FOR UPDATE');
    $carStmt->execute([$carId]);
    $car = $carStmt->fetch();

    if (!$car || $car['availability_status'] !== 'available') {
        $pdo->rollBack();
        flash('danger', 'This car is no longer available.');
        redirect($detailsUrl);
    }

    $rentalOptions = [
        'self_drive' => (bool)$car['self_drive_enabled'],
        'with_driver' => (bool)$car['with_driver_enabled'],
    ];
    if (!isset($rentalOptions[$rentalType]) || !$rentalOptions[$rentalType]) {
        $pdo->rollBack();
        flash('danger', 'Select a rental option available for this car.');
        redirect($detailsUrl);
    }

    if (!car_is_available_for_range($carId, $pickup, $return)) {
        $pdo->rollBack();
        flash('danger', 'This car is already booked for some of those dates.');
        redirect($detailsUrl);
    }

    $days = calculate_rental_days($pickup, $return);
    $minimumDays = max(1, (int)$car['min_rental_days']);
    $maximumDays = min((int)$car['max_rental_days'], max(1, (int)setting('max_rental_days', '30')));
    if ($days < $minimumDays || $days > $maximumDays) {
        $pdo->rollBack();
        flash('danger', "Rental duration must be between {$minimumDays} and {$maximumDays} days.");
        redirect($detailsUrl);
    }

    $dailyRate = (float)$car['daily_price'];
    $driverCharges = $rentalType === 'with_driver' ? $days * (float)$car['driver_charge'] : 0;
    $totalAmount = ($days * $dailyRate) + $driverCharges;
    $userId = current_user_id();

    $pdo->prepare("
        INSERT INTO bookings (
            booking_reference, user_id, car_id, pickup_date, pickup_time, return_date, return_time,
            pickup_location, return_location, rental_type, rental_days, daily_rate, driver_charges,
            security_deposit, total_amount, booking_status
        ) VALUES (?, ?, ?, ?, '09:00:00', ?, '09:00:00', ?, ?, ?, ?, ?, ?, ?, ?, 'pending')
    ")->execute([
        generate_booking_reference(), $userId, $carId, $pickup, $return,
        $pickupLocation, $returnLocation, $rentalType, $days, $dailyRate,
        $driverCharges, (float)$car['security_deposit'], $totalAmount,
    ]);

    $bookingId = (int)$pdo->lastInsertId();
    $pdo->prepare("
        INSERT INTO booking_status_history (booking_id, old_status, new_status, changed_by, notes)
        VALUES (?, NULL, 'pending', ?, 'Booking created by customer')
    ")->execute([$bookingId, $userId]);

    $pdo->commit();
    flash('success', 'Your booking request was submitted successfully.');
    redirect(BASE_URL . 'my-bookings.php');
} catch (PDOException $exception) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Create booking failed: ' . $exception->getMessage());
    flash('danger', 'The booking could not be saved. Please try again.');
    redirect($detailsUrl);
}
