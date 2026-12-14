<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
require dirname(__DIR__) . '/server/contact-service.php';

$directory = sys_get_temp_dir() . '/korsgaard-contact-tests-' . bin2hex(random_bytes(6));
mkdir($directory, 0700);
$config = [
    'allowed_origins' => ['https://korsgaardcopenhagen.dk'],
    'rate_key' => str_repeat('test-only-key-', 4),
    'rate_directory' => $directory . '/rate',
];
$request = ['method' => 'POST', 'origin' => 'https://korsgaardcopenhagen.dk',
    'type' => 'application/x-www-form-urlencoded', 'address' => '198.51.100.1',
    'time' => time(), 'length' => 100];
$input = ['name' => 'Testperson', 'email' => 'visitor@example.test', 'message' => 'Testbesked med æøå.', 'website' => ''];
$deliveries = 0;
$deliver = static function (array $fields) use (&$deliveries): void { $deliveries++; };
$checks = 0;
$check = static function (bool $condition, string $label) use (&$checks): void {
    if (!$condition) throw new RuntimeException('FAIL: ' . $label);
    $checks++;
};
$uniqueRequest = static function () use (&$request): array {
    static $address = 10;
    return array_replace($request, ['address' => '198.51.100.' . $address++]);
};
try {
    $check(contact_process($input, $request, $config, $deliver)['status'] === 200, 'valid input');
    foreach ([
        ['name' => ''], ['name' => str_repeat('ø', 101)], ['name' => "Name\r\nBcc: other@example.test"],
        ['name' => ['array']], ['email' => 'invalid'], ['email' => "a@example.test\r\nBcc:x@example.test"],
        ['email' => ['array']], ['email' => str_repeat('x', 255)],
        ['message' => ''], ['message' => str_repeat('ø', 5001)], ['message' => ['array']],
        ['message' => "bad\0message"], ['name' => "\xff"], ['message' => "\xff"],
    ] as $invalid) {
        $check(contact_process(array_replace($input, $invalid), $uniqueRequest(), $config, $deliver)['status'] === 422, 'invalid fields');
    }
    $check($deliveries === 1, 'invalid input never sent');
    $check(contact_process(array_replace($input, ['name' => str_repeat('ø', 100), 'message' => str_repeat('æ', 5000)]), $uniqueRequest(), $config, $deliver)['status'] === 200, 'inclusive Unicode limits');
    $check(contact_process(array_replace($input, ['website' => 'bot']), $uniqueRequest(), $config, $deliver)['status'] === 400, 'honeypot');
    $check(contact_process(array_replace($input, ['website' => '0']), $uniqueRequest(), $config, $deliver)['status'] === 400, 'zero honeypot');
    $check(contact_process(array_replace($input, ['website' => []]), $uniqueRequest(), $config, $deliver)['status'] === 400, 'array honeypot');
    $check(contact_process($input, array_replace($request, ['origin' => 'https://other.example']), $config, $deliver)['status'] === 403, 'foreign origin');
    $check(contact_process($input, array_replace($request, ['origin' => '']), $config, $deliver)['status'] === 403, 'missing origin');
    $check(contact_process($input, array_replace($request, ['length' => 65537]), $config, $deliver)['status'] === 413, 'request limit');
    $check(contact_process($input, array_replace($request, ['type' => 'application/json']), $config, $deliver)['status'] === 415, 'content type');
    $check(contact_process($input, array_replace($request, ['type' => 'application/x-www-form-urlencoded-evil']), $config, $deliver)['status'] === 415, 'exact content type');
    $check(contact_process($input, array_replace($request, ['method' => 'GET']), $config, $deliver)['status'] === 405, 'method');
    $check(contact_process($input, $uniqueRequest(), $config, static function (): void { throw new RuntimeException('SMTP fixture failure'); })['status'] === 502, 'mail failure');
    $limited = array_replace($request, ['address' => '198.51.100.200']);
    for ($i = 0; $i < 5; $i++) $check(contact_process($input, $limited, $config, $deliver)['status'] === 200, 'allowed attempt');
    $check(contact_process($input, $limited, $config, $deliver)['status'] === 429, 'sixth attempt rejected');
    $check(contact_process($input, array_replace($limited, ['time' => $request['time'] + 901]), $config, $deliver)['status'] === 200, 'limit expires');
    $privateRejected = false;
    putenv('CONTACT_CONFIG=' . dirname(__DIR__) . '/config/contact.example.php');
    try { contact_load_config(dirname(__DIR__)); } catch (RuntimeException) { $privateRejected = true; }
    $check($privateRejected, 'configuration inside public root rejected');
    foreach (glob($directory . '/rate/*.json') as $path) {
        $content = file_get_contents($path);
        $check(!str_contains($content, 'visitor') && !str_contains($content, 'Testperson')
            && !str_contains($content, '198.51.100'), 'no personal data in rate files');
    }
    $check(str_contains(contact_texts('en')['sent'], 'Thank you'), 'English status');
    $check(str_contains(contact_texts('da')['sent'], 'Tak'), 'Danish status');
    echo "PASS: {$checks} checks (validation, spam, rate limit, failures, privacy, language)\n";
} finally {
    foreach (glob($directory . '/rate/*') ?: [] as $path) unlink($path);
    if (is_file($directory . '/rate/.lock')) unlink($directory . '/rate/.lock');
    if (is_dir($directory . '/rate')) rmdir($directory . '/rate');
    rmdir($directory);
    putenv('CONTACT_CONFIG');
}
