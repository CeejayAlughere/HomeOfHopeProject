<?php
$newsletterMessages = [
    '1' => 'Thanks for subscribing!',
    'existing' => 'This email address is already subscribed.',
    'invalid' => 'Please enter a valid email address.',
    'error' => 'We could not save your subscription. Please try again.',
];
$newsletterStatus = $_GET['subscribed'] ?? '';
if (is_string($newsletterStatus) && isset($newsletterMessages[$newsletterStatus])):
?>
    <p class="text-white" role="status"><?= $newsletterMessages[$newsletterStatus] ?></p>
<?php endif; ?>
