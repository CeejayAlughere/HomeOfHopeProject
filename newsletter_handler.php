<?php

$host   = "localhost";
$dbName = "homeofhope";
$dbUser = "root";
$dbPass = "";

$pages = [
    'about.php',
    'blog.php',
    'causes.php',
    'contact.php',
    'cookies.php',
    'event.php',
    'fqa.php',
    'help.php',
    'index.php',
    'privacy.php',
    'service.php',
    'terms.php',
    'volunteer.php',
];
$page = $_POST['return_page'] ?? '';
if (!in_array($page, $pages, true)) {
    $page = 'index.php';
}

$input = $_POST['newsletter_email'] ?? '';
$email = is_string($input) ? trim($input) : '';
$status = 'invalid';
if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $dbUser, $dbPass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $check = $pdo->prepare("SELECT 1 FROM newsletter_subscribers WHERE email = :email LIMIT 1");
        $check->execute([':email' => $email]);
        if ($check->fetchColumn()) {
            $status = 'existing';
        } else {
            $stmt = $pdo->prepare("INSERT INTO newsletter_subscribers (email, subscribed_at) VALUES (:email, NOW())");
            $stmt->execute([':email' => $email]);
            $status = '1';
        }
    } catch (PDOException $e) {
        $status = (int) ($e->errorInfo[1] ?? 0) === 1062 ? 'existing' : 'error';
    }
}

header("Location: $page?subscribed=$status#newsletter", true, 303);
exit;
