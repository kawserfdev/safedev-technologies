<?php
require __DIR__ . '/inc/site.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ./');
    exit;
}

$field = fn (string $name, int $max = 200) => mb_substr(trim((string) ($_POST[$name] ?? '')), 0, $max);

// Bots fill the hidden field; pretend success so they don't retry.
if ($field('website_url_hp') !== '') {
    header('Location: ./?sent=1');
    exit;
}

session_start();
$now = time();
$_SESSION['submits'] = array_filter($_SESSION['submits'] ?? [], fn ($t) => $t > $now - 600);
if (count($_SESSION['submits']) >= 5) {
    header('Location: ./?sent=0');
    exit;
}

if ($field('type') === 'newsletter') {
    $email = filter_var($field('email', 120), FILTER_VALIDATE_EMAIL);
    if (!$email) {
        header('Location: ./?sent=0#contact-us');
        exit;
    }
    $_SESSION['submits'][] = $now;
    add_message(['type' => 'newsletter', 'email' => $email]);
    header('Location: ./?sent=sub#contact-us');
    exit;
}

$name = $field('name', 100);
$phone = $field('phone', 20);
if ($name === '' || strlen(preg_replace('/\D/', '', $phone)) < 6) {
    header('Location: ./?sent=0');
    exit;
}

$email = $field('email', 120);
$_SESSION['submits'][] = $now;
add_message([
    'type' => 'quote',
    'name' => $name,
    'phone' => $phone,
    'email' => filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : '',
    'company' => $field('company', 120),
    'website' => $field('website', 200),
    'service' => $field('service', 120),
    'budget' => $field('budget', 120),
    'start' => $field('start', 60),
    'message' => $field('message', 2000),
]);

header('Location: ./?sent=1');
exit;
