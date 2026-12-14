<?php
declare(strict_types=1);

require __DIR__ . '/server/contact-service.php';

// Bevar kun dokumenterede statusoplysninger i svarene, aldrig input eller SMTP-detaljer.
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
$language = ($_POST['language'] ?? '') === 'en' ? 'en' : 'da';
$texts = contact_texts($language);
$request = [
    'method' => $_SERVER['REQUEST_METHOD'] ?? '',
    'length' => (int) ($_SERVER['CONTENT_LENGTH'] ?? 0),
    'origin' => $_SERVER['HTTP_ORIGIN'] ?? '',
    'type' => $_SERVER['CONTENT_TYPE'] ?? '',
    'address' => $_SERVER['REMOTE_ADDR'] ?? '', // Stol ikke på klientens X-Forwarded-For.
];
if ($request['method'] !== 'POST') {
    $result = contact_result(405, 'method');
    header('Allow: POST');
} else {
    try {
        $config = contact_load_config(__DIR__);
        if (!is_file(__DIR__ . '/vendor/autoload.php')) throw new RuntimeException('Dependencies unavailable.');
        require __DIR__ . '/vendor/autoload.php';
        $result = contact_process($_POST, $request, $config, 'contact_send');
    } catch (Throwable) {
        $result = contact_result(503, 'unavailable');
    }
}
http_response_code($result['status']);
if ($result['status'] === 429) header('Retry-After: 900');
$payload = ['ok' => $result['ok'], 'message' => $texts[$result['code']], 'errors' => []];
foreach ($result['errors'] as $field => $code) $payload['errors'][$field] = $texts[$code];

if (str_contains(strtolower($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

// Almindelig formular-POST uden JavaScript får en læsbar statusside.
header('Content-Type: text/html; charset=utf-8');
$escape = static fn (string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$back = $language === 'en' ? 'en/contact.html' : 'kontakt.html';
?>
<!doctype html>
<html lang="<?= $language ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title><?= $escape($texts['title']) ?> | Korsgaard Copenhagen</title>
  <link rel="stylesheet" href="css/styles.css">
</head>
<body>
  <main class="contact-result page-width">
    <h1><?= $escape($texts['title']) ?></h1>
    <p><?= $escape($payload['message']) ?></p>
    <?php if ($payload['errors'] !== []): ?>
    <ul><?php foreach ($payload['errors'] as $message): ?><li><?= $escape($message) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <p><a href="mailto:contact@korsgaardcopenhagen.dk"><?= CONTACT_ADDRESS ?></a></p>
    <a class="pill pill--solid" href="<?= $back ?>"><?= $escape($texts['back']) ?></a>
  </main>
</body>
</html>
