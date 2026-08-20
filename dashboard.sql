CREATE DATABASE IF NOT EXISTS agritech_driver
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE agritech_driver;




CREATE TABLE drivers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    driver_code VARCHAR(30) UNIQUE NOT NULL,

    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,

    email VARCHAR(150) UNIQUE NOT NULL,
    phone VARCHAR(30),

    password_hash VARCHAR(255) NOT NULL,

    profile_image VARCHAR(500),

    license_number VARCHAR(100) UNIQUE,

    status ENUM(
        'online',
        'offline',
        'busy',
        'suspended'
    ) DEFAULT 'offline',

    rating DECIMAL(3,2) DEFAULT 5.00,

    total_deliveries INT UNSIGNED DEFAULT 0,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP
);




CREATE TABLE vehicles (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    driver_id INT UNSIGNED,

    vehicle_type VARCHAR(100) NOT NULL,
    vehicle_model VARCHAR(150),

    plate_number VARCHAR(50) UNIQUE NOT NULL,

    color VARCHAR(50),

    year YEAR,

    capacity_kg DECIMAL(10,2),

    fuel_type ENUM(
        'petrol',
        'diesel',
        'electric',
        'hybrid'
    ) DEFAULT 'diesel',

    status ENUM(
        'active',
        'maintenance',
        'inactive'
    ) DEFAULT 'active',

    image VARCHAR(500),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE SET NULL
);




CREATE TABLE locations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(200) NOT NULL,

    address VARCHAR(500),

    city VARCHAR(100),

    region VARCHAR(100),

    country VARCHAR(100) DEFAULT 'Cameroon',

    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);




CREATE TABLE deliveries (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    delivery_code VARCHAR(50) UNIQUE NOT NULL,

    driver_id INT UNSIGNED,

    vehicle_id INT UNSIGNED,

    pickup_location_id INT UNSIGNED,
    destination_location_id INT UNSIGNED,

    title VARCHAR(255) NOT NULL,

    category VARCHAR(100),

    description TEXT,

    package_weight DECIMAL(10,2),

    distance_km DECIMAL(10,2),

    estimated_minutes INT UNSIGNED,

    delivery_fee DECIMAL(12,2) DEFAULT 0,

    status ENUM(
        'pending',
        'accepted',
        'scheduled',
        'en_route',
        'arrived',
        'completed',
        'cancelled'
    ) DEFAULT 'pending',

    scheduled_at DATETIME NULL,

    started_at DATETIME NULL,

    completed_at DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE SET NULL,

    FOREIGN KEY (vehicle_id)
        REFERENCES vehicles(id)
        ON DELETE SET NULL,

    FOREIGN KEY (pickup_location_id)
        REFERENCES locations(id)
        ON DELETE SET NULL,

    FOREIGN KEY (destination_location_id)
        REFERENCES locations(id)
        ON DELETE SET NULL
);




CREATE TABLE delivery_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    delivery_id INT UNSIGNED NOT NULL,

    item_name VARCHAR(255) NOT NULL,

    quantity INT UNSIGNED DEFAULT 1,

    unit VARCHAR(50),

    weight_kg DECIMAL(10,2),

    description TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (delivery_id)
        REFERENCES deliveries(id)
        ON DELETE CASCADE
);


CREATE TABLE trip_tracking (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    delivery_id INT UNSIGNED NOT NULL,

    driver_id INT UNSIGNED,

    latitude DECIMAL(10,7) NOT NULL,

    longitude DECIMAL(10,7) NOT NULL,

    speed_kmh DECIMAL(8,2),

    heading DECIMAL(8,2),

    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (delivery_id)
        REFERENCES deliveries(id)
        ON DELETE CASCADE,

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE SET NULL,

    INDEX idx_delivery_tracking (
        delivery_id,
        recorded_at
    )
)

CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    driver_id INT UNSIGNED NOT NULL,

    title VARCHAR(255) NOT NULL,

    message TEXT NOT NULL,

    type ENUM(
        'delivery',
        'payment',
        'system',
        'support',
        'vehicle'
    ) DEFAULT 'system',

    is_read BOOLEAN DEFAULT FALSE,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE CASCADE,

    INDEX idx_driver_notifications (
        driver_id,
        is_read,
        created_at
    )
);




CREATE TABLE support_tickets (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    ticket_code VARCHAR(50) UNIQUE NOT NULL,

    driver_id INT UNSIGNED NOT NULL,

    subject VARCHAR(255) NOT NULL,

    category VARCHAR(100),

    message TEXT NOT NULL,

    status ENUM(
        'open',
        'in_progress',
        'resolved',
        'closed'
    ) DEFAULT 'open',

    priority ENUM(
        'low',
        'normal',
        'high',
        'urgent'
    ) DEFAULT 'normal',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE CASCADE
);




CREATE TABLE payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    delivery_id INT UNSIGNED NOT NULL,

    driver_id INT UNSIGNED NOT NULL,

    amount DECIMAL(12,2) NOT NULL,

    currency VARCHAR(10) DEFAULT 'XAF',

    payment_status ENUM(
        'pending',
        'processing',
        'paid',
        'failed'
    ) DEFAULT 'pending',

    payment_method VARCHAR(50),

    paid_at DATETIME NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (delivery_id)
        REFERENCES deliveries(id)
        ON DELETE CASCADE,

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE CASCADE
);




CREATE TABLE driver_statistics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    driver_id INT UNSIGNED NOT NULL,

    statistic_date DATE NOT NULL,

    total_deliveries INT UNSIGNED DEFAULT 0,

    completed_deliveries INT UNSIGNED DEFAULT 0,

    cancelled_deliveries INT UNSIGNED DEFAULT 0,

    total_distance_km DECIMAL(12,2) DEFAULT 0,

    total_earnings DECIMAL(12,2) DEFAULT 0,

    average_rating DECIMAL(3,2) DEFAULT 5.00,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_driver_date (
        driver_id,
        statistic_date
    ),

    FOREIGN KEY (driver_id)
        REFERENCES drivers(id)
        ON DELETE CASCADE
);