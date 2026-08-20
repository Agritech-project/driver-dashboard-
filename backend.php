<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

$formType = $_POST['form_type'] ?? '';

if ($formType === 'support') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || $email === '' || $subject === '' || $message === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Please fill in all fields.']);
        exit;
    }

    $payload = [
        'name' => $name,
        'email' => $email,
        'subject' => $subject,
        'message' => $message,
        'created_at' => date('c'),
    ];

    $file = __DIR__ . '/support_requests.json';
    $requests = [];

    if (file_exists($file)) {
        $existing = json_decode(file_get_contents($file), true);
        if (is_array($existing)) {
            $requests = $existing;
        }
    }

    $requests[] = $payload;
    file_put_contents($file, json_encode($requests, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

    echo json_encode([
        'success' => true,
        'message' => 'Support request saved successfully.',
        'data' => $payload,
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unsupported form type.']);
