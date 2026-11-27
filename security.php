<?php
// Security helpers, loaded first by every page.

session_start();

// CSRF: every form sends back a secret token that another website cannot know.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403);
        exit("Formulaire expiré ou invalide : revenez en arrière, rechargez la page et recommencez.");
    }
}

// Hidden field to put inside every <form method="post">.
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
}

// XSS: turns <, >, & and quotes into harmless text before displaying data.
function h($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

// Saves an uploaded picture and returns its new file name, or null if it is refused.
function saveImage(array $file, string $folder): ?string
{
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    // The extension decides whether the server would run the file: only pictures are allowed.
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowedTypes = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'gif' => 'image/gif'];
    if (!isset($allowedTypes[$extension])) {
        return null;
    }

    // The content must really be a picture of that type, not just a renamed file.
    $info = @getimagesize($file['tmp_name']);
    if ($info === false || $info['mime'] !== $allowedTypes[$extension]) {
        return null;
    }

    // Random name: the visitor cannot choose it, nor overwrite another picture.
    $name = bin2hex(random_bytes(16)) . '.' . $extension;

    return move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $folder . '/' . $name) ? $name : null;
}
