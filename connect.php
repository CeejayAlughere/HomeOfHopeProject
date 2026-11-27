<?php

// ── Database config ──────────────────────────────────────────
$host     = "localhost";
$dbName   = "homeofhope";
$username = "root";        // change to your DB username
$password = "";            // change to your DB password

// ── Connect ──────────────────────────────────────────────────
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbName;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    header("Location: contact.php?error=1#contact-feedback", true, 303);
    exit;
}

// ── Sanitize inputs ──────────────────────────────────────────
$name    = htmlspecialchars(trim($_POST['name']    ?? ''));
$email   = htmlspecialchars(trim($_POST['email']   ?? ''));
$subject = htmlspecialchars(trim($_POST['subject'] ?? ''));
$message = htmlspecialchars(trim($_POST['message'] ?? ''));

// ── Basic validation ─────────────────────────────────────────
if (!$name || !$email || !$subject || !$message) {
    header("Location: contact.php?error=1#contact-feedback", true, 303);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact.php?error=1#contact-feedback", true, 303);
    exit;
}

// ── Insert into DB ────────────────────────────────────────────
try {
    $stmt = $pdo->prepare("
        INSERT INTO contact_messages (name, email, subject, message, submitted_at)
        VALUES (:name, :email, :subject, :message, NOW())
    ");

    $stmt->execute([
        ':name'    => $name,
        ':email'   => $email,
        ':subject' => $subject,
        ':message' => $message,
    ]);

    // Redirect back with success flag
    header("Location: contact.php?sent=1#contact-feedback", true, 303);
    exit;

} catch (PDOException $e) {
    header("Location: contact.php?error=1#contact-feedback", true, 303);
    exit;
}
?>