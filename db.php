<?php

function getDb(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $db   = getenv('DB_NAME') ?: 'agritech_driver';
    $user = getenv('DB_USER') ?: 'root';
    $pass = getenv('DB_PASS') ?: '';
    $charset = 'utf8mb4';

    $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, $user, $pass, $options);

    return $pdo;
}

function getDriverProfile(): array
{
    $fallback = [
        'name' => 'John Nwosu',
        'role' => 'Driver',
        'welcome' => 'Welcome back, John 👋',
        'tagline' => 'Stay safe and deliver freshness!',
        'phone' => '+237 653 248 440',
        'vehicle' => 'Toyota Hilux • CE 4589 AB',
        'rating' => '4.9 / 5.0',
        'profile_image' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80',
    ];

    try {
        $pdo = getDb();
        $stmt = $pdo->prepare(
            'SELECT first_name, last_name, phone, rating, profile_image FROM drivers WHERE id = :id LIMIT 1'
        );
        $stmt->execute(['id' => 1]);
        $driver = $stmt->fetch();

        if (!$driver) {
            return $fallback;
        }

        return [
            'name' => trim(($driver['first_name'] ?? 'John') . ' ' . ($driver['last_name'] ?? 'Nwosu')),
            'role' => 'Driver',
            'welcome' => 'Welcome back, ' . ($driver['first_name'] ?? 'John') . ' 👋',
            'tagline' => 'Stay safe and deliver freshness!',
            'phone' => $driver['phone'] ?: '+237 653 248 440',
            'vehicle' => 'Toyota Hilux • CE 4589 AB',
            'rating' => number_format((float) ($driver['rating'] ?? 4.9), 1) . ' / 5.0',
            'profile_image' => $driver['profile_image'] ?: $fallback['profile_image'],
        ];
    } catch (Throwable $e) {
        return $fallback;
    }
}

function getDriverDeliveries(): array
{
    $fallback = [
        ['title' => 'Fresh Tomatoes', 'status' => 'En Route', 'pickup_name' => 'Mbalmayo Farm Cluster', 'destination_name' => 'Yaoundé Central Market', 'scheduled_at' => date('Y-m-d H:i:s'), 'distance_km' => 48, 'estimated_minutes' => 90, 'category_name' => 'Farm Produce'],
        ['title' => 'Rice Bags (20 bags)', 'status' => 'Pending Pickup', 'pickup_name' => 'Edea Agro Co-op', 'destination_name' => 'Douala Wholesalers', 'scheduled_at' => date('Y-m-d H:i:s'), 'distance_km' => 112, 'estimated_minutes' => 110, 'category_name' => 'Agricultural Goods'],
        ['title' => 'Fresh Vegetables', 'status' => 'Scheduled', 'pickup_name' => 'Ngomedzap Farm', 'destination_name' => 'Buea Retail Hub', 'scheduled_at' => date('Y-m-d H:i:s', strtotime('+1 day')), 'distance_km' => 73, 'estimated_minutes' => 95, 'category_name' => 'Fresh Produce'],
    ];

    try {
        $pdo = getDb();
        $stmt = $pdo->prepare(
            'SELECT d.title,
                    CASE d.status
                        WHEN "en_route" THEN "En Route"
                        WHEN "pending" THEN "Pending Pickup"
                        WHEN "scheduled" THEN "Scheduled"
                        WHEN "accepted" THEN "Accepted"
                        WHEN "completed" THEN "Completed"
                        ELSE UPPER(LEFT(d.status, 1)) + SUBSTRING(d.status, 2)
                    END AS status_label,
                    d.status,
                    d.distance_km,
                    d.estimated_minutes,
                    d.scheduled_at,
                    pickup.name AS pickup_name,
                    destination.name AS destination_name,
                    d.category AS category_name
             FROM deliveries d
             LEFT JOIN locations pickup ON pickup.id = d.pickup_location_id
             LEFT JOIN locations destination ON destination.id = d.destination_location_id
             WHERE d.driver_id = :driverId
             ORDER BY d.created_at DESC
             LIMIT 3'
        );
        $stmt->execute(['driverId' => 1]);
        $rows = $stmt->fetchAll();

        if (!$rows) {
            return $fallback;
        }

        $formatted = [];
        foreach ($rows as $row) {
            $formatted[] = [
                'title' => $row['title'] ?: 'Delivery',
                'status' => $row['status_label'] ?: ucfirst(str_replace('_', ' ', (string) $row['status'])),
                'pickup_name' => $row['pickup_name'] ?: 'Pickup location',
                'destination_name' => $row['destination_name'] ?: 'Destination',
                'scheduled_at' => $row['scheduled_at'] ?: date('Y-m-d H:i:s'),
                'distance_km' => (float) ($row['distance_km'] ?? 0),
                'estimated_minutes' => (int) ($row['estimated_minutes'] ?? 0),
                'category_name' => $row['category_name'] ?: 'Agricultural Goods',
            ];
        }

        return $formatted;
    } catch (Throwable $e) {
        return $fallback;
    }
}

function getDriverEarnings(): array
{
    $fallback = [
        ['title' => 'Fresh Tomatoes', 'location' => 'Yaoundé Central Market', 'amount' => 18400],
        ['title' => 'Rice Bags', 'location' => 'Douala Wholesalers', 'amount' => 21800],
        ['title' => 'Vegetable Bundle', 'location' => 'Buea Retail Hub', 'amount' => 8000],
    ];

    try {
        $pdo = getDb();
        $stmt = $pdo->prepare(
            'SELECT d.title, dest.name AS destination_name, p.amount
             FROM payments p
             INNER JOIN deliveries d ON d.id = p.delivery_id
             LEFT JOIN locations dest ON dest.id = d.destination_location_id
             WHERE p.driver_id = :driverId AND p.payment_status = "paid"
             ORDER BY p.paid_at DESC, p.created_at DESC
             LIMIT 3'
        );
        $stmt->execute(['driverId' => 1]);
        $rows = $stmt->fetchAll();

        if (!$rows) {
            return $fallback;
        }

        return array_map(static fn ($row) => [
            'title' => $row['title'] ?: 'Delivery Payment',
            'location' => $row['destination_name'] ?: 'Delivery destination',
            'amount' => (float) ($row['amount'] ?? 0),
        ], $rows);
    } catch (Throwable $e) {
        return $fallback;
    }
}

function getUnreadMessageCount(): int
{
    try {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT COUNT(*) AS total FROM notifications WHERE driver_id = :driverId AND is_read = 0');
        $stmt->execute(['driverId' => 1]);
        return (int) ($stmt->fetch()['total'] ?? 0);
    } catch (Throwable $e) {
        return 3;
    }
}

function getDriverNotifications(): array
{
    $fallback = [
        ['sender' => 'Support Center', 'preview' => 'Your route request was approved.', 'time' => '2m ago', 'unread' => true, 'color' => 'green'],
        ['sender' => 'Farm Coordinator', 'preview' => 'Please confirm pickup time for rice delivery.', 'time' => '1h ago', 'unread' => false, 'color' => 'blue'],
        ['sender' => 'Operations', 'preview' => 'New payment notice has been attached to your account.', 'time' => '3h ago', 'unread' => false, 'color' => 'purple'],
    ];

    try {
        $pdo = getDb();
        $stmt = $pdo->prepare(
            'SELECT title, message, is_read, created_at
             FROM notifications
             WHERE driver_id = :driverId
             ORDER BY created_at DESC
             LIMIT 3'
        );
        $stmt->execute(['driverId' => 1]);
        $rows = $stmt->fetchAll();

        if (!$rows) {
            return $fallback;
        }

        $mapColors = ['green', 'blue', 'purple'];
        $formatted = [];
        foreach ($rows as $index => $row) {
            $formatted[] = [
                'sender' => $row['title'] ?: 'System',
                'preview' => $row['message'] ?: 'New update for your driver account.',
                'time' => formatRelativeTime($row['created_at']),
                'unread' => (bool) ($row['is_read'] == 0),
                'color' => $mapColors[$index % count($mapColors)],
            ];
        }

        return $formatted;
    } catch (Throwable $e) {
        return $fallback;
    }
}

function formatRelativeTime(string $dateTime): string
{
    $timestamp = strtotime($dateTime);
    if ($timestamp === false) {
        return 'recently';
    }

    $diff = max(1, time() - $timestamp);
    $minutes = floor($diff / 60);
    $hours = floor($minutes / 60);
    $days = floor($hours / 24);

    if ($days > 0) {
        return $days . 'd ago';
    }
    if ($hours > 0) {
        return $hours . 'h ago';
    }
    if ($minutes > 0) {
        return $minutes . 'm ago';
    }

    return 'just now';
}
