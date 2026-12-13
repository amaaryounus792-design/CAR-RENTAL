-- ============================================================
-- Car Rental Management System Database
-- Database: car_rental_db
-- ============================================================

CREATE DATABASE IF NOT EXISTS car_rental_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE car_rental_db;

-- ============================================================
-- TABLE: users
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    account_status ENUM('active','inactive','suspended') NOT NULL DEFAULT 'active',
    must_change_password TINYINT(1) NOT NULL DEFAULT 0,
    failed_login_attempts INT NOT NULL DEFAULT 0,
    last_login_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_users_email (email),
    INDEX idx_users_role (role)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: categories
-- ============================================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    image VARCHAR(255) DEFAULT NULL,
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: cars
-- ============================================================
CREATE TABLE cars (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    brand VARCHAR(80) NOT NULL,
    model VARCHAR(80) NOT NULL,
    year INT NOT NULL,
    daily_price DECIMAL(10,2) NOT NULL,
    weekly_price DECIMAL(10,2) DEFAULT NULL,
    monthly_price DECIMAL(10,2) DEFAULT NULL,
    security_deposit DECIMAL(10,2) NOT NULL DEFAULT 0,
    transmission ENUM('Manual','Automatic') NOT NULL DEFAULT 'Manual',
    fuel_type ENUM('Petrol','Diesel','Hybrid','Electric','CNG') NOT NULL DEFAULT 'Petrol',
    engine_capacity VARCHAR(30) DEFAULT NULL,
    seating_capacity INT NOT NULL DEFAULT 5,
    color VARCHAR(50) DEFAULT NULL,
    mileage VARCHAR(50) DEFAULT NULL,
    registration_number VARCHAR(50) DEFAULT NULL,
    air_conditioning TINYINT(1) NOT NULL DEFAULT 1,
    description TEXT,
    self_drive_enabled TINYINT(1) NOT NULL DEFAULT 1,
    with_driver_enabled TINYINT(1) NOT NULL DEFAULT 1,
    driver_charge DECIMAL(10,2) NOT NULL DEFAULT 0,
    availability_status ENUM('available','rented','maintenance') NOT NULL DEFAULT 'available',
    featured TINYINT(1) NOT NULL DEFAULT 0,
    min_rental_days INT NOT NULL DEFAULT 1,
    max_rental_days INT NOT NULL DEFAULT 30,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    deleted_at DATETIME NULL,
    CONSTRAINT fk_cars_category FOREIGN KEY (category_id) REFERENCES categories(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_cars_category (category_id),
    INDEX idx_cars_availability (availability_status),
    INDEX idx_cars_featured (featured),
    INDEX idx_cars_deleted (deleted_at)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: car_images
-- ============================================================
CREATE TABLE car_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    car_id INT NOT NULL,
    image_path VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_car_images_car FOREIGN KEY (car_id) REFERENCES cars(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_car_images_car (car_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: bookings
-- ============================================================
CREATE TABLE bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_reference VARCHAR(30) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    pickup_date DATE NOT NULL,
    pickup_time TIME NOT NULL,
    return_date DATE NOT NULL,
    return_time TIME NOT NULL,
    pickup_location VARCHAR(150) NOT NULL,
    return_location VARCHAR(150) NOT NULL,
    rental_type ENUM('self_drive','with_driver') NOT NULL DEFAULT 'self_drive',
    rental_days INT NOT NULL,
    daily_rate DECIMAL(10,2) NOT NULL,
    driver_charges DECIMAL(10,2) NOT NULL DEFAULT 0,
    additional_charges DECIMAL(10,2) NOT NULL DEFAULT 0,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    security_deposit DECIMAL(10,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    booking_status ENUM('pending','confirmed','rejected','cancelled','completed') NOT NULL DEFAULT 'pending',
    cancellation_reason TEXT NULL,
    admin_notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_bookings_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_bookings_car FOREIGN KEY (car_id) REFERENCES cars(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_bookings_user (user_id),
    INDEX idx_bookings_car (car_id),
    INDEX idx_bookings_status (booking_status),
    INDEX idx_bookings_dates (pickup_date, return_date)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: payments
-- ============================================================
CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    user_id INT NOT NULL,
    payment_method ENUM('cash','bank_transfer','online','demo') NOT NULL DEFAULT 'cash',
    transaction_reference VARCHAR(100) NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_type ENUM('rental','deposit','refund') NOT NULL DEFAULT 'rental',
    payment_status ENUM('pending','paid','failed','refunded','partially_paid') NOT NULL DEFAULT 'pending',
    payment_date DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_payments_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_payments_booking (booking_id),
    INDEX idx_payments_status (payment_status)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: reviews
-- ============================================================
CREATE TABLE reviews (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    booking_id INT NOT NULL,
    rating TINYINT NOT NULL CHECK (rating BETWEEN 1 AND 5),
    comment TEXT,
    status ENUM('pending','approved','rejected','hidden') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_reviews_car FOREIGN KEY (car_id) REFERENCES cars(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_reviews_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_reviews_status (status),
    INDEX idx_reviews_car (car_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: contact_messages
-- ============================================================
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('new','read','replied','archived') NOT NULL DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_contact_status (status)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: website_settings
-- ============================================================
CREATE TABLE website_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: booking_status_history
-- ============================================================
CREATE TABLE booking_status_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    booking_id INT NOT NULL,
    old_status VARCHAR(30) DEFAULT NULL,
    new_status VARCHAR(30) NOT NULL,
    changed_by INT DEFAULT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_bsh_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON UPDATE CASCADE ON DELETE CASCADE,
    INDEX idx_bsh_booking (booking_id)
) ENGINE=InnoDB;

-- ============================================================
-- TABLE: favorites
-- ============================================================
CREATE TABLE favorites (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_fav_user_car (user_id, car_id),
    CONSTRAINT fk_fav_user FOREIGN KEY (user_id) REFERENCES users(id) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_fav_car FOREIGN KEY (car_id) REFERENCES cars(id) ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- INITIAL ADMIN ACCOUNT
-- Username: Ammar | Password: Ammar
-- Hash generated with password_hash('Ammar', PASSWORD_DEFAULT)
-- ============================================================
INSERT INTO users (full_name, email, phone, password, role, account_status, must_change_password)
VALUES ('Ammar', 'admin@carrental.local', '03001234567',
'$2y$10$zYYpwYuw1HzpEYduMMGjRutqOAP9PzZuWHmxXIV5bRp5ATOCPQ6zC',
'admin', 'active', 1);

-- ============================================================
-- DEFAULT CATEGORIES
-- ============================================================
INSERT INTO categories (category_name, description, status) VALUES
('Economy', 'Affordable and fuel-efficient vehicles perfect for city driving.', 'active'),
('Sedan', 'Comfortable sedans for daily commuting and business travel.', 'active'),
('Luxury', 'Premium vehicles for special occasions and executive travel.', 'active'),
('SUV', 'Spacious SUVs for family trips and rough terrain.', 'active'),
('Sports', 'High-performance sports cars for thrill seekers.', 'active'),
('Electric', 'Eco-friendly electric vehicles with zero emissions.', 'active'),
('Family', 'Large family vehicles with extra seating and comfort.', 'active');

-- ============================================================
-- SAMPLE CARS (20 vehicles)
-- ============================================================
INSERT INTO cars (category_id, brand, model, year, daily_price, weekly_price, monthly_price, security_deposit,
transmission, fuel_type, engine_capacity, seating_capacity, color, mileage, registration_number,
air_conditioning, description, self_drive_enabled, with_driver_enabled, driver_charge,
availability_status, featured) VALUES
(1,'Toyota','Corolla',2022,6000,38000,150000,20000,'Automatic','Petrol','1.6L',5,'White','25,000 km','LEB-2022-001',1,'Reliable and comfortable sedan, ideal for daily use.',1,1,1500,'available',1),
(1,'Honda','Civic',2023,7500,47000,185000,25000,'Automatic','Petrol','1.8L',5,'Black','12,000 km','LEB-2023-002',1,'Sporty and modern with excellent fuel economy.',1,1,1500,'available',1),
(1,'Toyota','Yaris',2021,4500,28000,110000,15000,'Automatic','Petrol','1.3L',5,'Silver','40,000 km','LEB-2021-003',1,'Compact, efficient, and easy to drive in the city.',1,1,1200,'available',0),
(1,'Suzuki','Swift',2022,4000,25000,98000,12000,'Manual','Petrol','1.2L',5,'Blue','30,000 km','LEB-2022-004',1,'Budget-friendly hatchback with great mileage.',1,1,1000,'available',0),
(2,'Honda','City',2022,6500,41000,160000,20000,'Automatic','Petrol','1.5L',5,'White','18,000 km','LEB-2022-005',1,'Premium sedan with refined driving experience.',1,1,1500,'available',1),
(4,'Toyota','Fortuner',2023,15000,95000,380000,50000,'Automatic','Diesel','2.8L',7,'Black','8,000 km','LEB-2023-006',1,'Powerful SUV perfect for families and off-road trips.',1,1,2500,'available',1),
(4,'Toyota','Prado',2022,18000,115000,450000,60000,'Automatic','Diesel','3.0L',7,'White','15,000 km','LEB-2022-007',1,'Luxury off-roader with exceptional comfort.',1,1,3000,'available',1),
(4,'Kia','Sportage',2023,9000,56000,220000,25000,'Automatic','Petrol','2.0L',5,'Grey','10,000 km','LEB-2023-008',1,'Modern SUV with advanced safety features.',1,1,2000,'available',0),
(4,'Hyundai','Tucson',2023,9500,59000,230000,25000,'Automatic','Petrol','2.0L',5,'Red','9,000 km','LEB-2023-009',1,'Stylish SUV with premium interior.',1,1,2000,'available',0),
(3,'BMW','3 Series',2023,25000,158000,620000,80000,'Automatic','Petrol','2.0L',5,'Black','5,000 km','LEB-2023-010',1,'Luxury sports sedan with premium features.',1,1,4000,'available',1),
(3,'Mercedes-Benz','C-Class',2023,28000,175000,700000,90000,'Automatic','Petrol','2.0L',5,'White','4,000 km','LEB-2023-011',1,'Elegant and powerful luxury vehicle.',1,1,4500,'available',1),
(3,'Audi','A4',2022,22000,138000,550000,70000,'Automatic','Petrol','2.0L',5,'Silver','7,000 km','LEB-2022-012',1,'German engineering with premium comfort.',1,1,4000,'available',0),
(4,'Toyota','Land Cruiser',2021,30000,188000,750000,100000,'Automatic','Diesel','4.5L',7,'White','25,000 km','LEB-2021-013',1,'Ultimate luxury off-road vehicle.',1,1,5000,'available',1),
(1,'Suzuki','Alto',2021,3000,19000,75000,10000,'Manual','Petrol','0.8L',4,'White','35,000 km','LEB-2021-014',1,'Most economical car for city travel.',1,1,800,'available',0),
(4,'MG','HS',2022,8500,53000,210000,22000,'Automatic','Petrol','1.5L',5,'Blue','12,000 km','LEB-2022-015',1,'Well-equipped SUV with modern styling.',1,1,2000,'available',0),
(7,'Honda','BR-V',2022,7000,44000,175000,20000,'Automatic','Petrol','1.5L',7,'Grey','16,000 km','LEB-2022-016',1,'Spacious family car with 7 seats.',1,1,1800,'available',0),
(1,'Kia','Picanto',2022,3500,22000,85000,10000,'Manual','Petrol','1.0L',4,'Red','20,000 km','LEB-2022-017',1,'Compact and agile city car.',1,1,900,'available',0),
(2,'Hyundai','Elantra',2023,8000,50000,200000,25000,'Automatic','Petrol','1.8L',5,'Silver','8,000 km','LEB-2023-018',1,'Sleek and modern sedan with great features.',1,1,1800,'available',0),
(2,'Toyota','Camry',2023,12000,75000,300000,35000,'Automatic','Hybrid','2.5L',5,'White','6,000 km','LEB-2023-019',1,'Premium hybrid sedan with exceptional comfort.',1,1,2500,'available',1),
(3,'BMW','5 Series',2023,32000,200000,800000,100000,'Automatic','Petrol','3.0L',5,'Black','3,000 km','LEB-2023-020',1,'Ultimate luxury executive sedan.',1,1,5000,'available',1);

-- ============================================================
-- SAMPLE CAR IMAGES
-- ============================================================
INSERT INTO car_images (car_id, image_path, is_primary) VALUES
(1,'assets/uploads/cars/car-01.jpg',1),
(2,'assets/uploads/cars/car-02.jpg',1),
(3,'assets/uploads/cars/car-03.jpg',1),
(4,'assets/uploads/cars/car-04.jpg',1),
(5,'assets/uploads/cars/car-05.jpg',1),
(6,'assets/uploads/cars/car-06.jpg',1),
(7,'assets/uploads/cars/car-07.jpg',1),
(8,'assets/uploads/cars/car-08.jpg',1),
(9,'assets/uploads/cars/car-09.jpg',1),
(10,'assets/uploads/cars/car-10.jpg',1),
(11,'assets/uploads/cars/car-11.jpg',1),
(12,'assets/uploads/cars/car-12.jpg',1),
(13,'assets/uploads/cars/car-13.jpg',1),
(14,'assets/uploads/cars/car-14.jpg',1),
(15,'assets/uploads/cars/car-15.jpg',1),
(16,'assets/uploads/cars/car-16.jpg',1),
(17,'assets/uploads/cars/car-17.jpg',1),
(18,'assets/uploads/cars/car-18.jpg',1),
(19,'assets/uploads/cars/car-19.jpg',1),
(20,'assets/uploads/cars/car-20.jpg',1);

-- ============================================================
-- SAMPLE CUSTOMERS
-- Password for all demo customers: Password123
-- Hash: password_hash('Password123', PASSWORD_DEFAULT)
-- ============================================================
INSERT INTO users (full_name, email, phone, password, role, account_status) VALUES
('Ali Khan','ali@example.com','03001234501','$2y$10$b6xQsIVAbsYWnDGZqYoyw.wGhnPeeKkuXD3bFBW7ePpTufaKr8wke','customer','active'),
('Sara Ahmed','sara@example.com','03001234502','$2y$10$b6xQsIVAbsYWnDGZqYoyw.wGhnPeeKkuXD3bFBW7ePpTufaKr8wke','customer','active'),
('Bilal Hassan','bilal@example.com','03001234503','$2y$10$b6xQsIVAbsYWnDGZqYoyw.wGhnPeeKkuXD3bFBW7ePpTufaKr8wke','customer','active'),
('Ayesha Malik','ayesha@example.com','03001234504','$2y$10$b6xQsIVAbsYWnDGZqYoyw.wGhnPeeKkuXD3bFBW7ePpTufaKr8wke','customer','active'),
('Usman Tariq','usman@example.com','03001234505','$2y$10$b6xQsIVAbsYWnDGZqYoyw.wGhnPeeKkuXD3bFBW7ePpTufaKr8wke','customer','active');

-- ============================================================
-- SAMPLE BOOKINGS
-- ============================================================
INSERT INTO bookings (booking_reference, user_id, car_id, pickup_date, pickup_time, return_date, return_time,
pickup_location, return_location, rental_type, rental_days, daily_rate, driver_charges,
additional_charges, discount_amount, security_deposit, total_amount, booking_status) VALUES
('BK-2025-0001',2,1,'2025-01-10','09:00:00','2025-01-13','09:00:00','Lahore','Lahore','self_drive',3,6000,0,0,0,20000,18000,'completed'),
('BK-2025-0002',3,6,'2025-01-15','10:00:00','2025-01-18','10:00:00','Karachi','Karachi','with_driver',3,15000,7500,0,0,50000,45000,'confirmed'),
('BK-2025-0003',4,10,'2025-01-20','11:00:00','2025-01-22','11:00:00','Islamabad','Islamabad','self_drive',2,25000,0,0,0,80000,50000,'pending'),
('BK-2025-0004',5,3,'2025-02-01','08:00:00','2025-02-05','08:00:00','Lahore','Lahore','self_drive',4,4500,0,0,0,15000,18000,'confirmed'),
('BK-2025-0005',2,7,'2025-02-10','09:00:00','2025-02-12','09:00:00','Rawalpindi','Islamabad','with_driver',2,18000,6000,0,0,60000,36000,'pending');

-- ============================================================
-- SAMPLE PAYMENTS
-- ============================================================
INSERT INTO payments (booking_id, user_id, payment_method, transaction_reference, amount, payment_type, payment_status, payment_date) VALUES
(1,2,'cash','TXN-CASH-001',18000,'rental','paid','2025-01-10 09:30:00'),
(2,3,'bank_transfer','TXN-BANK-001',45000,'rental','paid','2025-01-15 10:15:00'),
(4,5,'online','TXN-ONL-001',18000,'rental','paid','2025-02-01 08:30:00'),
(3,4,'cash',NULL,50000,'rental','pending',NULL);

-- ============================================================
-- SAMPLE REVIEWS
-- ============================================================
INSERT INTO reviews (user_id, car_id, booking_id, rating, comment, status) VALUES
(2,1,1,5,'Excellent car! Very comfortable and clean. Highly recommended.',  'approved'),
(5,3,4,4,'Good fuel economy and smooth drive. Will book again.', 'approved'),
(3,6,2,5,'The Fortuner was perfect for our family trip. Great service!', 'approved');

-- ============================================================
-- SAMPLE CONTACT MESSAGES
-- ============================================================
INSERT INTO contact_messages (name, email, phone, subject, message, status) VALUES
('Hamza Ali','hamza@example.com','03001112233','Inquiry about long-term rental','Hi, I want to rent a car for 2 months. Do you offer any discounts?','new'),
('Fatima Noor','fatima@example.com','03004445566','Booking modification','I need to change my pickup date. Please guide me.','read');

-- ============================================================
-- WEBSITE SETTINGS
-- ============================================================
INSERT INTO website_settings (setting_key, setting_value) VALUES
('site_name','Elite Car'),
('site_description','Premium car rental service offering luxury and everyday vehicles at competitive prices.'),
('hero_heading','Find Your Perfect Ride'),
('hero_subheading','Explore our collection of premium vehicles and enjoy a comfortable, reliable, and affordable car rental experience.'),
('hero_background','assets/uploads/website/hero-bg.jpg'),
('hero_primary_btn','Browse Cars'),
('hero_secondary_btn','Search Cars'),
('contact_email','info@elitecarrental.com'),
('contact_phone','+92 300 1234567'),
('contact_address','123 Main Boulevard, Gulberg III, Lahore, Pakistan'),
('business_hours','Mon - Sat: 9:00 AM - 9:00 PM'),
('social_facebook','https://facebook.com'),
('social_instagram','https://instagram.com'),
('social_twitter','https://twitter.com'),
('footer_description','Elite Car Rental provides premium vehicles with reliable service across Pakistan.'),
('footer_copyright','© 2025 Elite Car Rental. All Rights Reserved.'),
('currency','PKR'),
('min_rental_days','1'),
('max_rental_days','30'),
('default_security_deposit','20000'),
('default_driver_charge','1500'),
('booking_approval_required','1'),
('registration_enabled','1'),
('reviews_enabled','1'),
('maintenance_mode','0'),
('featured_car_limit','6'),
('about_content','Elite Car Rental is a premier car rental company in Pakistan, established in 2015. We provide a wide range of vehicles from economy cars to luxury sedans, all maintained to the highest standards.'),
('about_mission','To provide reliable, affordable, and premium car rental services that exceed customer expectations.'),
('about_vision','To become Pakistan''s most trusted car rental platform by combining technology with exceptional service.');

-- ============================================================
-- END OF DATABASE
-- ============================================================