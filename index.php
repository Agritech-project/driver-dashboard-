<?php
require_once __DIR__ . '/db.php';

$driver = getDriverProfile();

$navItems = [
    ['id' => 'dashboard', 'label' => 'Driver Dashboard', 'icon' => 'layout-dashboard', 'active' => true],
    ['id' => 'deliveries', 'label' => 'My Deliveries', 'icon' => 'package'],
    ['id' => 'pickup-requests', 'label' => 'Pickup Requests', 'icon' => 'map-pin'],
    ['id' => 'earnings', 'label' => 'Earnings', 'icon' => 'wallet'],
    ['id' => 'profile', 'label' => 'Profile', 'icon' => 'user'],
    ['id' => 'messages', 'label' => 'Messages', 'icon' => 'message-circle', 'badge' => $unreadMessageCount],
    ['id' => 'support', 'label' => 'Support', 'icon' => 'headphones'],
    ['id' => 'settings', 'label' => 'Settings', 'icon' => 'settings'],
];

$deliveries = getDriverDeliveries();
$earnings = getDriverEarnings();
$messages = getDriverNotifications();
$unreadMessageCount = getUnreadMessageCount();

$settings = [
    ['name' => 'Push notifications', 'description' => 'Get alerts for deliveries, tasks, and updates.', 'enabled' => true],
    ['name' => 'Auto-route optimization', 'description' => 'Let the app suggest better routes on every trip.', 'enabled' => true],
    ['name' => 'Profile visibility', 'description' => 'Show your profile and rating to partner farms.', 'enabled' => false],
];

$dashboardStats = [
    ['label' => 'Assigned', 'value' => '12', 'description' => 'Assigned Deliveries', 'type' => 'green'],
    ['label' => 'Completed', 'value' => '9', 'description' => 'Completed Trips', 'type' => 'orange'],
    ['label' => 'This Month', 'value' => '₦186,500', 'description' => 'Total Earnings', 'type' => 'blue'],
    ['label' => 'Excellent', 'value' => '4.9', 'description' => 'Driver Rating', 'type' => 'purple'],
];

$pickupRequests = [
    ['title' => 'North Farm Collection', 'status' => 'Open', 'statusClass' => 'success', 'details' => 'Pick up 18 crates of pepper from North Farm before 12:30 PM.', 'location' => 'Bamenda', 'time' => '11:30 AM'],
    ['title' => 'Lakeview Produce', 'status' => 'Pending', 'statusClass' => 'warning', 'details' => 'Need a refrigerated truck for fresh lettuce and cucumber transfers.', 'location' => 'Buea', 'time' => '2:00 PM'],
];

function formatCurrency($amount) {
    return '₦' . number_format((float) $amount, 0, '.', ',');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="AgriTech Driver Dashboard - Smart agricultural logistics and delivery management">
    <meta name="theme-color" content="#008F4C">
    <title>AgriTech | Driver Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIINfQ3rQ9mZs6uYJQm6Y0M7vZ9k5K8V8s=" crossorigin="">
    <link rel="stylesheet" href="main.css">
</head>
<body>
<div class="app-wrapper">
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-logo">
                <i data-lucide="leaf"></i>
            </div>
            <div class="brand-text">
                <h1>AgriTech</h1>
                <p>Smart Farming. Better Harvest.</p>
            </div>
        </div>

        <nav class="sidebar-navigation" aria-label="Main navigation">
            <ul class="navigation-list">
                <?php foreach ($navItems as $item): ?>
                    <li class="navigation-item <?php echo !empty($item['active']) ? 'active' : ''; ?>">
                        <a href="#<?php echo htmlspecialchars($item['id']); ?>"
                           class="navigation-link"
                           data-label="<?php echo htmlspecialchars($item['label']); ?>"
                           data-nav-target="<?php echo htmlspecialchars($item['id']); ?>"
                           <?php echo !empty($item['active']) ? 'aria-current="page"' : ''; ?>>
                            <?php if (!empty($item['badge'])): ?>
                                <span class="navigation-icon-wrapper">
                                    <i data-lucide="<?php echo htmlspecialchars($item['icon']); ?>"></i>
                                    <span class="navigation-badge"><?php echo (int) $item['badge']; ?></span>
                                </span>
                            <?php else: ?>
                                <i data-lucide="<?php echo htmlspecialchars($item['icon']); ?>"></i>
                            <?php endif; ?>
                            <span><?php echo htmlspecialchars($item['label']); ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <div class="sidebar-bottom">
            <button type="button" class="logout-button" id="logoutButton" aria-label="Logout">
                <i data-lucide="log-out"></i>
                <span>Logout</span>
            </button>
        </div>
    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

    <main class="main-content" id="mainContent">
        <header class="top-header">
            <div class="header-left">
                <button type="button" class="menu-button" id="menuButton" aria-label="Open navigation menu" aria-expanded="false" aria-controls="sidebar">
                    <i data-lucide="menu"></i>
                </button>

                <div class="welcome-section">
                    <h2>
                        <?php echo htmlspecialchars($driver['welcome']); ?>
                    </h2>
                    <p><?php echo htmlspecialchars($driver['tagline']); ?></p>
                </div>
            </div>

            <div class="header-right">
                <div class="notification-wrapper">
                    <button type="button" class="notification-button" id="notificationButton" aria-label="Notifications" aria-expanded="false" aria-controls="notificationPanel">
                        <i data-lucide="bell"></i>
                        <span class="notification-badge"><?php echo count($messages); ?></span>
                    </button>

                    <div class="notification-panel" id="notificationPanel" aria-hidden="true">
                        <div class="notification-header">
                            <h3>Notifications</h3>
                            <button type="button" id="markNotificationsRead">Mark all as read</button>
                        </div>
                        <div class="notification-list">
                            <article class="notification-item unread">
                                <div class="notification-icon green"><i data-lucide="package"></i></div>
                                <div class="notification-content">
                                    <h4>New delivery assigned</h4>
                                    <p>Your Fresh Tomatoes delivery is ready.</p>
                                    <span><?php echo htmlspecialchars($messages[0]['time'] ?? 'just now'); ?></span>
                                </div>
                            </article>
                            <?php foreach (array_slice($messages, 1) as $msg): ?>
                                <article class="notification-item <?php echo !empty($msg['unread']) ? 'unread' : ''; ?>">
                                    <div class="notification-icon <?php echo htmlspecialchars($msg['color'] ?? 'blue'); ?>"><i data-lucide="<?php echo $msg['color'] === 'green' ? 'package' : ($msg['color'] === 'blue' ? 'truck' : 'message-circle'); ?>"></i></div>
                                    <div class="notification-content">
                                        <h4><?php echo htmlspecialchars($msg['sender']); ?></h4>
                                        <p><?php echo htmlspecialchars($msg['preview']); ?></p>
                                        <span><?php echo htmlspecialchars($msg['time']); ?></span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="profile-wrapper">
                    <button type="button" class="profile-button" id="profileButton" aria-expanded="false" aria-controls="profileDropdown">
                        <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=100&q=80" alt="John Nwosu profile photo" class="profile-image">
                        <span class="profile-information">
                            <strong><?php echo htmlspecialchars($driver['name']); ?></strong>
                            <small><?php echo htmlspecialchars($driver['role']); ?></small>
                        </span>
                        <i data-lucide="chevron-down"></i>
                    </button>

                    <div class="profile-dropdown" id="profileDropdown" aria-hidden="true">
                        <a href="#profile"><i data-lucide="user"></i><span>My Profile</span></a>
                        <a href="#settings"><i data-lucide="settings"></i><span>Account Settings</span></a>
                        <button type="button" id="profileLogoutButton"><i data-lucide="log-out"></i><span>Logout</span></button>
                    </div>
                </div>
            </div>
        </header>

        <div class="dashboard-container visible" id="dashboard">
            <section class="statistics-section" aria-labelledby="statisticsHeading">
                <div class="section-heading visually-hidden">
                    <h2 id="statisticsHeading">Driver Statistics</h2>
                </div>

                <div class="statistics-grid">
                    <?php foreach ($dashboardStats as $stat): ?>
                        <article class="stat-card stat-card-<?php echo htmlspecialchars($stat['type']); ?>">
                            <div class="stat-card-top">
                                <div class="stat-icon">
                                    <i data-lucide="<?php echo $stat['type'] === 'green' ? 'leaf' : ($stat['type'] === 'orange' ? 'check-circle' : ($stat['type'] === 'blue' ? 'wallet' : 'star')); ?>"></i>
                                </div>
                                <span class="stat-card-label"><?php echo htmlspecialchars($stat['label']); ?></span>
                            </div>
                            <div class="stat-card-content">
                                <h3><?php echo htmlspecialchars($stat['value']); ?></h3>
                                <p><?php echo htmlspecialchars($stat['description']); ?></p>
                                <?php if ($stat['type'] === 'purple'): ?>
                                    <div class="rating-stars" aria-label="4.9 out of 5 stars">
                                        <i data-lucide="star"></i>
                                        <i data-lucide="star"></i>
                                        <i data-lucide="star"></i>
                                        <i data-lucide="star"></i>
                                        <i data-lucide="star"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <a href="#earnings" class="stat-card-link">View Details <i data-lucide="arrow-right"></i></a>
                        </article>
                    <?php endforeach; ?>
                </div>
            </section>

            <section class="main-dashboard-grid">
                <section class="deliveries-section dashboard-card" id="deliveries" aria-labelledby="deliveriesHeading">
                    <div class="card-header">
                        <div>
                            <span class="section-eyebrow">DELIVERY MANAGEMENT</span>
                            <h2 id="deliveriesHeading">My Assigned Deliveries</h2>
                        </div>
                        <button type="button" class="primary-button small-button" id="viewAllDeliveries">View All <i data-lucide="arrow-right"></i></button>
                    </div>
                    <div class="delivery-list">
                        <?php foreach ($deliveries as $index => $delivery): ?>
                            <article class="delivery-card" data-delivery-id="delivery-<?php echo $index + 1; ?>">
                                <div class="delivery-image-wrapper">
                                    <img src="https://images.unsplash.com/<?php echo $index === 0 ? 'photo-1546094096-0df4bcaaa337' : 'photo-1586201375761-83865001e31c'; ?>?auto=format&fit=crop&w=500&q=80" alt="<?php echo htmlspecialchars($delivery['name']); ?>" class="delivery-image">
                                    <span class="delivery-number"><?php echo str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT); ?></span>
                                </div>
                                <div class="delivery-information">
                                    <div class="delivery-title-row">
                                        <div>
                                            <span class="delivery-category"><?php echo htmlspecialchars($delivery['category']); ?></span>
                                            <h3><?php echo htmlspecialchars($delivery['name']); ?></h3>
                                        </div>
                                        <span class="status-badge <?php echo $delivery['status'] === 'En Route' ? 'status-enroute' : ($delivery['status'] === 'Pending Pickup' ? 'status-pending' : 'status-scheduled'); ?>" data-status>
                                            <?php echo htmlspecialchars($delivery['status']); ?>
                                        </span>
                                    </div>
                                    <div class="delivery-route">
                                        <div class="route-item">
                                            <span class="route-icon pickup"><i data-lucide="map-pin"></i></span>
                                            <div>
                                                <small>Pickup</small>
                                                <strong><?php echo htmlspecialchars($delivery['pickup']); ?></strong>
                                            </div>
                                        </div>
                                        <div class="route-line"></div>
                                        <div class="route-item">
                                            <span class="route-icon destination"><i data-lucide="map-pin"></i></span>
                                            <div>
                                                <small>Destination</small>
                                                <strong><?php echo htmlspecialchars($delivery['destination']); ?></strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="delivery-meta">
                                        <span><i data-lucide="calendar"></i><?php echo htmlspecialchars($delivery['date']); ?></span>
                                        <span><i data-lucide="clock"></i><?php echo htmlspecialchars($delivery['time']); ?></span>
                                        <span><i data-lucide="route"></i><?php echo htmlspecialchars($delivery['distance']); ?></span>
                                    </div>
                                    <div class="delivery-actions">
                                        <button type="button" class="secondary-button view-details-button" data-delivery="delivery-<?php echo $index + 1; ?>">
                                            View Details
                                            <i data-lucide="arrow-right"></i>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <div class="dashboard-right-column">
                    <section class="trip-card dashboard-card" id="currentTrip" aria-labelledby="tripHeading">
                        <div class="card-header">
                            <div>
                                <span class="section-eyebrow">LIVE DELIVERY</span>
                                <h2 id="tripHeading">Current Trip</h2>
                            </div>
                            <span class="live-status"><span class="live-dot"></span>Live Tracking</span>
                        </div>
                        <div class="map-container" id="tripMap" aria-label="Current delivery route map">
                            <div class="map-loading"><i data-lucide="map"></i><span>Loading route...</span></div>
                        </div>
                        <div class="map-locations">
                            <div class="map-location">
                                <span class="location-marker pickup-marker"><i data-lucide="map-pin"></i></span>
                                <div>
                                    <small>Pickup</small>
                                    <strong>Mbalmayo Farm</strong>
                                </div>
                            </div>
                            <div class="map-route-connector"></div>
                            <div class="map-location">
                                <span class="location-marker destination-marker"><i data-lucide="map-pin"></i></span>
                                <div>
                                    <small>Destination</small>
                                    <strong>Yaoundé Central Market</strong>
                                </div>
                            </div>
                        </div>
                        <div class="trip-statistics">
                            <?php
                            $tripStats = [
                                ['icon' => 'route', 'label' => 'Distance Left', 'value' => '18 km'],
                                ['icon' => 'clock', 'label' => 'ETA', 'value' => '28 mins'],
                                ['icon' => 'truck', 'label' => 'Status', 'value' => 'On the way', 'class' => 'trip-status-text'],
                            ];
                            ?>
                            <?php foreach ($tripStats as $stat): ?>
                                <div class="trip-stat">
                                    <span class="trip-stat-icon"><i data-lucide="<?php echo htmlspecialchars($stat['icon']); ?>"></i></span>
                                    <div>
                                        <small><?php echo htmlspecialchars($stat['label']); ?></small>
                                        <strong class="<?php echo !empty($stat['class']) ? htmlspecialchars($stat['class']) : ''; ?>"><?php echo htmlspecialchars($stat['value']); ?></strong>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </section>

                    <section class="vehicle-card dashboard-card" id="vehicle" aria-labelledby="vehicleHeading">
                        <div class="card-header">
                            <div>
                                <span class="section-eyebrow">VEHICLE INFORMATION</span>
                                <h2 id="vehicleHeading">My Vehicle</h2>
                            </div>
                            <button type="button" class="text-button" id="editVehicleButton"><i data-lucide="edit-3"></i>Edit</button>
                        </div>
                        <div class="vehicle-content">
                            <div class="vehicle-image-wrapper">
                                <img src="https://images.unsplash.com/photo-1558981806-ec527fa84c39?auto=format&fit=crop&w=800&q=80" alt="Toyota Hilux delivery vehicle" class="vehicle-image">
                            </div>
                            <div class="vehicle-information">
                                <h3>Toyota Hilux</h3>
                                <p class="vehicle-plate">CE 4589 AB</p>
                                <div class="vehicle-status-list">
                                    <div class="vehicle-status"><i data-lucide="check-circle"></i><span>Verified &amp; Approved</span></div>
                                    <div class="vehicle-status"><i data-lucide="check-circle"></i><span>Insured</span></div>
                                    <div class="vehicle-status"><i data-lucide="check-circle"></i><span>Ready for Delivery</span></div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </section>

            <section class="bottom-information-grid" aria-label="Safety and support">
                <article class="safety-card">
                    <div class="safety-icon"><i data-lucide="shield-check"></i></div>
                    <div class="safety-content">
                        <span class="section-eyebrow">DRIVER SAFETY</span>
                        <h2>Drive Safe, Deliver Fresh!</h2>
                        <p>Your work helps farmers reach more markets and feed more families.</p>
                    </div>
                    <div class="safety-decoration"><i data-lucide="leaf"></i></div>
                </article>

                <article class="support-card" id="support">
                    <div class="support-icon"><i data-lucide="headphones"></i></div>
                    <div class="support-content">
                        <span class="section-eyebrow">DRIVER SUPPORT</span>
                        <h2>Need Help?</h2>
                        <p>Contact our support team anytime.</p>
                    </div>
                    <button type="button" class="support-button" id="contactSupportButton">Contact Support <i data-lucide="arrow-right"></i></button>
                </article>
            </section>

            <footer class="dashboard-footer">
                <p>© 2024 AgriTech. All rights reserved.</p>
            </footer>
        </div>

        <section class="nav-panel" id="pickup-requests" aria-labelledby="pickupRequestsHeading">
            <div class="panel-header">
                <div>
                    <span class="section-eyebrow">ROUTE REQUESTS</span>
                    <h2 id="pickupRequestsHeading">Pickup Requests</h2>
                </div>
                <button type="button" class="primary-button small-button">New Request</button>
            </div>
            <div class="panel-grid">
                <?php foreach ($pickupRequests as $pickup): ?>
                    <article class="info-card">
                        <div class="info-card-header">
                            <span class="info-pill <?php echo htmlspecialchars($pickup['statusClass']); ?>"><?php echo htmlspecialchars($pickup['status']); ?></span>
                            <strong><?php echo htmlspecialchars($pickup['title']); ?></strong>
                        </div>
                        <p><?php echo htmlspecialchars($pickup['details']); ?></p>
                        <div class="info-meta">
                            <span><i data-lucide="map-pin"></i> <?php echo htmlspecialchars($pickup['location']); ?></span>
                            <span><i data-lucide="clock"></i> <?php echo htmlspecialchars($pickup['time']); ?></span>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="nav-panel" id="earnings" aria-labelledby="earningsHeading">
            <div class="panel-header">
                <div>
                    <span class="section-eyebrow">FINANCIAL SUMMARY</span>
                    <h2 id="earningsHeading">Earnings</h2>
                </div>
                <button type="button" class="secondary-button small-button">Download Report</button>
            </div>
            <div class="earnings-summary">
                <div class="summary-card"><small>Today</small><strong>₦48,200</strong></div>
                <div class="summary-card"><small>This Week</small><strong>₦186,500</strong></div>
                <div class="summary-card"><small>This Month</small><strong>₦742,000</strong></div>
            </div>
            <div class="transaction-list">
                <?php foreach ($earnings as $entry): ?>
                    <div class="transaction-row">
                        <div>
                            <strong><?php echo htmlspecialchars($entry['title']); ?></strong>
                            <small><?php echo htmlspecialchars($entry['location']); ?></small>
                        </div>
                        <span><?php echo formatCurrency($entry['amount']); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="nav-panel" id="profile" aria-labelledby="profileHeading">
            <div class="panel-header">
                <div>
                    <span class="section-eyebrow">ACCOUNT</span>
                    <h2 id="profileHeading">Profile</h2>
                </div>
                <button type="button" class="text-button">Edit info</button>
            </div>
            <div class="profile-layout">
                <div class="profile-avatar-box">
                    <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80" alt="John Nwosu profile photo">
                </div>
                <div class="profile-details">
                    <h3><?php echo htmlspecialchars($driver['name']); ?></h3>
                    <p><?php echo htmlspecialchars($driver['role']); ?> • Verified</p>
                    <ul>
                        <li><span>Phone</span><strong><?php echo htmlspecialchars($driver['phone']); ?></strong></li>
                        <li><span>Vehicle</span><strong><?php echo htmlspecialchars($driver['vehicle']); ?></strong></li>
                        <li><span>Rating</span><strong><?php echo htmlspecialchars($driver['rating']); ?></strong></li>
                    </ul>
                </div>
            </div>
        </section>

        <section class="nav-panel" id="messages" aria-labelledby="messagesHeading">
            <div class="panel-header">
                <div>
                    <span class="section-eyebrow">COMMUNICATION</span>
                    <h2 id="messagesHeading">Messages</h2>
                </div>
                <button type="button" class="primary-button small-button">Compose</button>
            </div>
            <div class="message-list">
                <?php foreach ($messages as $message): ?>
                    <article class="message-item <?php echo !empty($message['unread']) ? 'unread' : ''; ?>">
                        <div class="message-avatar <?php echo htmlspecialchars($message['color']); ?>"><?php echo strtoupper(substr($message['sender'], 0, 1)); ?></div>
                        <div>
                            <strong><?php echo htmlspecialchars($message['sender']); ?></strong>
                            <p><?php echo htmlspecialchars($message['preview']); ?></p>
                        </div>
                        <span><?php echo htmlspecialchars($message['time']); ?></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>

        <section class="nav-panel" id="settings" aria-labelledby="settingsHeading">
            <div class="panel-header">
                <div>
                    <span class="section-eyebrow">PREFERENCES</span>
                    <h2 id="settingsHeading">Settings</h2>
                </div>
            </div>
            <div class="settings-list">
                <?php foreach ($settings as $setting): ?>
                    <div class="setting-row">
                        <div>
                            <strong><?php echo htmlspecialchars($setting['name']); ?></strong>
                            <p><?php echo htmlspecialchars($setting['description']); ?></p>
                        </div>
                        <label class="toggle-switch">
                            <input type="checkbox" data-setting="<?php echo htmlspecialchars(strtolower(str_replace(' ', '-', $setting['name']))); ?>" <?php echo $setting['enabled'] ? 'checked' : ''; ?>>
                            <span></span>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
</div>

<div class="modal-overlay" id="supportModal" aria-hidden="true">
    <div class="modal support-modal" role="dialog" aria-modal="true" aria-labelledby="supportModalTitle">
        <div class="modal-header">
            <div>
                <span class="section-eyebrow">DRIVER SUPPORT</span>
                <h2 id="supportModalTitle">How can we help?</h2>
            </div>
            <button type="button" class="modal-close" data-close-modal="supportModal" aria-label="Close support form"><i data-lucide="x"></i></button>
        </div>

        <div class="modal-body">
            <form id="supportForm" method="post" action="backend.php">
                <input type="hidden" name="form_type" value="support">
                <div class="form-field">
                    <label for="supportName">Full name</label>
                    <input id="supportName" name="name" type="text" placeholder="Your name" required>
                </div>
                <div class="form-field">
                    <label for="supportEmail">Email</label>
                    <input id="supportEmail" name="email" type="email" placeholder="you@example.com" required>
                </div>
                <div class="form-field">
                    <label for="supportSubject">Subject</label>
                    <input id="supportSubject" name="subject" type="text" placeholder="Issue topic" required>
                </div>
                <div class="form-field">
                    <label for="supportMessage">Message</label>
                    <textarea id="supportMessage" name="message" rows="5" placeholder="Tell us what you need help with..." required></textarea>
                </div>
                <button type="submit" class="primary-button">Send request</button>
            </form>
        </div>
    </div>
</div>

<div class="toast-container" aria-live="polite" aria-atomic="true"></div>

<script src="https://unpkg.com/lucide@latest"></script>
<script src="script.js"></script>
</body>
</html>
