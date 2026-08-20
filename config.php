<?php

$driver = [
    'name' => 'John Nwosu',
    'role' => 'Driver',
    'welcome' => 'Welcome back, John 👋',
    'tagline' => 'Stay safe and deliver freshness!',
    'phone' => '+237 653 248 440',
    'vehicle' => 'Toyota Hilux • CE 4589 AB',
    'rating' => '4.9 / 5.0',
];

$navItems = [
    ['id' => 'dashboard', 'label' => 'Driver Dashboard', 'icon' => 'layout-dashboard', 'active' => true],
    ['id' => 'deliveries', 'label' => 'My Deliveries', 'icon' => 'package'],
    ['id' => 'pickup-requests', 'label' => 'Pickup Requests', 'icon' => 'map-pin'],
    ['id' => 'earnings', 'label' => 'Earnings', 'icon' => 'wallet'],
    ['id' => 'profile', 'label' => 'Profile', 'icon' => 'user'],
    ['id' => 'messages', 'label' => 'Messages', 'icon' => 'message-circle', 'badge' => 3],
    ['id' => 'support', 'label' => 'Support', 'icon' => 'headphones'],
    ['id' => 'settings', 'label' => 'Settings', 'icon' => 'settings'],
];

$deliveries = [
    [
        'name' => 'Fresh Tomatoes',
        'status' => 'En Route',
        'pickup' => 'Mbalmayo Farm Cluster',
        'destination' => 'Yaoundé Central Market',
        'date' => 'Today',
        'time' => '10:00 AM',
        'distance' => '48 km',
        'category' => 'Farm Produce',
    ],
    [
        'name' => 'Rice Bags (20 bags)',
        'status' => 'Pending Pickup',
        'pickup' => 'Edea Agro Co-op',
        'destination' => 'Douala Wholesalers',
        'date' => 'Today',
        'time' => '1:00 PM',
        'distance' => '112 km',
        'category' => 'Agricultural Goods',
    ],
];

$earnings = [
    ['title' => 'Fresh Tomatoes', 'location' => 'Yaoundé Central Market', 'amount' => 18400],
    ['title' => 'Rice Bags', 'location' => 'Douala Wholesalers', 'amount' => 21800],
    ['title' => 'Vegetable Bundle', 'location' => 'Buea Retail Hub', 'amount' => 8000],
];

$messages = [
    ['sender' => 'Support Center', 'preview' => 'Your route request was approved.', 'time' => '2m ago', 'unread' => true, 'color' => 'green'],
    ['sender' => 'Farm Coordinator', 'preview' => 'Please confirm pickup time for rice delivery.', 'time' => '1h ago', 'unread' => false, 'color' => 'blue'],
    ['sender' => 'Operations', 'preview' => 'New payment notice has been attached to your account.', 'time' => '3h ago', 'unread' => false, 'color' => 'purple'],
];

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
    [
        'title' => 'North Farm Collection',
        'status' => 'Open',
        'statusClass' => 'success',
        'details' => 'Pick up 18 crates of pepper from North Farm before 12:30 PM.',
        'location' => 'Bamenda',
        'time' => '11:30 AM',
    ],
    [
        'title' => 'Lakeview Produce',
        'status' => 'Pending',
        'statusClass' => 'warning',
        'details' => 'Need a refrigerated truck for fresh lettuce and cucumber transfers.',
        'location' => 'Buea',
        'time' => '2:00 PM',
    ],
];

function formatCurrency(int|float $amount): string
{
    return '₦' . number_format($amount, 0, '.', ',');
}
