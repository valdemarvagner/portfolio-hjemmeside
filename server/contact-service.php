<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

const CONTACT_ADDRESS = 'contact@korsgaardcopenhagen.dk';

function contact_texts(string $language): array
{
    if ($language === 'en') {
        return [
            'title' => 'Contact', 'back' => 'Back to the contact page',
            'sent' => 'Thank you. Your message has been sent.',
            'invalid' => 'Please check the fields and try again.',
            'blocked' => 'Your message could not be accepted. Please contact me by email.',
            'rate_limited' => 'Too many attempts. Please wait 15 minutes or contact me by email.',
            'unavailable' => 'The form is temporarily unavailable. Please email contact@korsgaardcopenhagen.dk.',
            'send_failed' => 'Sending could not be confirmed. Please email contact@korsgaardcopenhagen.dk.',
            'method' => 'Please use the contact form to send a message.',
            'too_large' => 'The message is too large. Please shorten it and try again.',
            'name' => 'Enter your name (up to 100 characters).',
            'email' => 'Enter a valid email address (up to 254 characters).',
            'message' => 'Enter your message (up to 5,000 characters).',
        ];
    }
    return [
        'title' => 'Kontakt', 'back' => 'Tilbage til kontaktsiden',
        'sent' => 'Tak. Din besked er sendt.',
        'invalid' => 'Kontrollér felterne, og prøv igen.',
        'blocked' => 'Beskeden kunne ikke accepteres. Kontakt mig venligst på mail.',
        'rate_limited' => 'For mange forsøg. Vent 15 minutter, eller kontakt mig på mail.',
        'unavailable' => 'Formularen er midlertidigt utilgængelig. Skriv til contact@korsgaardcopenhagen.dk.',
        'send_failed' => 'Afsendelsen kunne ikke bekræftes. Skriv til contact@korsgaardcopenhagen.dk.',
        'method' => 'Brug kontaktformularen til at sende en besked.',
        'too_large' => 'Beskeden er for stor. Forkort den, og prøv igen.',
        'name' => 'Skriv dit navn (højst 100 tegn).',
        'email' => 'Skriv en gyldig e-mailadresse (højst 254 tegn).',
        'message' => 'Skriv din besked (højst 5.000 tegn).',
    ];
}

function contact_result(int $status, string $code, array $errors = []): array
{
    return ['status' => $status, 'ok' => $status === 200, 'code' => $code, 'errors' => $errors];
}

function contact_is_private_path(string $path, string $publicRoot): bool
{
    $resolved = realpath($path);
    return $resolved !== false
        && $resolved !== $publicRoot
        && !str_starts_with($resolved, $publicRoot . DIRECTORY_SEPARATOR);
}

function contact_load_config(string $publicRoot): array
{
    $path = getenv('CONTACT_CONFIG') ?: dirname($publicRoot) . '/korsgaard-private/contact.php';
    if (!is_file($path) || !contact_is_private_path($path, $publicRoot)) {
        throw new RuntimeException('Private configuration required.');
    }
    $config = require $path;
    if (!is_array($config)) {
        throw new RuntimeException('Invalid configuration.');
    }
    foreach (['smtp_host', 'smtp_username', 'smtp_password', 'rate_directory', 'rate_key'] as $key) {
        if (!isset($config[$key]) || !is_string($config[$key]) || $config[$key] === '') {
            throw new RuntimeException('Incomplete configuration.');
        }
    }
    $rateParent = dirname($config['rate_directory']);
    if (strlen($config['rate_key']) < 32 || !contact_is_private_path($rateParent, $publicRoot)) {
        throw new RuntimeException('Private rate storage required.');
    }
    if (file_exists($config['rate_directory']) && !contact_is_private_path($config['rate_directory'], $publicRoot)) {
        throw new RuntimeException('Private rate storage required.');
    }
    return $config;
}

// Kun fem tidsstempler og en HMAC-nøgle gemmes. Ingen rå IP, navne eller beskeder.
function contact_allow_attempt(string $address, array $config, int $now): bool
{
    $directory = $config['rate_directory'];
    if (!is_dir($directory) && !@mkdir($directory, 0700, true) && !is_dir($directory)) {
        throw new RuntimeException('Rate storage unavailable.');
    }
    $lock = @fopen($directory . '/.lock', 'c');
    if ($lock === false || !flock($lock, LOCK_EX)) {
        if (is_resource($lock)) fclose($lock);
        throw new RuntimeException('Rate storage unavailable.');
    }
    try {
        // Den fælles lås sikrer, at oprydning og samtidige indsendelser ikke kolliderer.
        foreach (new DirectoryIterator($directory) as $entry) {
            if ($entry->isFile() && preg_match('/^[a-f0-9]{64}\.json$/', $entry->getFilename())
                && $entry->getMTime() < $now - 900) {
                @unlink($entry->getPathname());
            }
        }
        $key = hash_hmac('sha256', $address, $config['rate_key']);
        $path = $directory . '/' . $key . '.json';
        $attempts = [];
        if (is_file($path)) {
            $stored = file_get_contents($path);
            if ($stored === false) throw new RuntimeException('Rate storage unavailable.');
            $attempts = json_decode($stored, true, flags: JSON_THROW_ON_ERROR);
            if (!is_array($attempts)) throw new RuntimeException('Invalid rate storage.');
        }
        $attempts = array_values(array_filter($attempts, static fn ($time) => is_int($time) && $time > $now - 900));
        if (count($attempts) >= 5) return false;
        $attempts[] = $now;
        if (file_put_contents($path, json_encode($attempts, JSON_THROW_ON_ERROR)) === false) {
            throw new RuntimeException('Rate storage unavailable.');
        }
        @chmod($path, 0600);
        return true;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}

function contact_process(array $input, array $request, array $config, callable $deliver): array
{
    if (($request['method'] ?? '') !== 'POST') return contact_result(405, 'method');
    if (($request['length'] ?? 0) > 65536) return contact_result(413, 'too_large');
    $origins = $config['allowed_origins'] ?? ['https://korsgaardcopenhagen.dk'];
    if (!is_array($origins) || !in_array($request['origin'] ?? '', $origins, true)) {
        return contact_result(403, 'blocked');
    }
    $contentType = strtolower(trim(explode(';', $request['type'] ?? '')[0]));
    if ($contentType !== 'application/x-www-form-urlencoded') {
        return contact_result(415, 'blocked');
    }
    if (($input['website'] ?? '') !== '') return contact_result(400, 'blocked');

    try {
        if (!contact_allow_attempt($request['address'] ?? '', $config, $request['time'] ?? time())) {
            return contact_result(429, 'rate_limited');
        }
    } catch (Throwable) {
        return contact_result(503, 'unavailable');
    }

    $fields = [];
    foreach (['name', 'email', 'message'] as $key) {
        $fields[$key] = is_string($input[$key] ?? null) ? trim($input[$key]) : '';
    }
    $errors = [];
    if ($fields['name'] === '' || !mb_check_encoding($fields['name'], 'UTF-8')
        || mb_strlen($fields['name'], 'UTF-8') > 100 || preg_match('/[\r\n\x00]/', $fields['name'])) {
        $errors['name'] = 'name';
    }
    if (strlen($fields['email']) > 254 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)
        || preg_match('/[\r\n\x00]/', $fields['email'])) {
        $errors['email'] = 'email';
    }
    if ($fields['message'] === '' || !mb_check_encoding($fields['message'], 'UTF-8')
        || mb_strlen($fields['message'], 'UTF-8') > 5000 || str_contains($fields['message'], "\0")) {
        $errors['message'] = 'message';
    }
    if ($errors !== []) return contact_result(422, 'invalid', $errors);

    try {
        $deliver($fields, $config);
    } catch (Throwable) {
        // SMTP-fejl og input udskrives eller logges ikke: de kan indeholde private oplysninger.
        return contact_result(502, 'send_failed');
    }
    return contact_result(200, 'sent');
}

function contact_send(array $fields, array $config): void
{
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $config['smtp_host'];
    $mail->Port = (int) ($config['smtp_port'] ?? 587);
    $mail->SMTPAuth = true;
    $mail->Username = $config['smtp_username'];
    $mail->Password = $config['smtp_password'];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Timeout = 10;
    $mail->SMTPDebug = 0;
    // Kun til isoleret lokal test med en betroet test-CA; TLS-verifikation slås aldrig fra.
    if (!empty($config['smtp_ca_file'])) {
        $mail->SMTPOptions = ['ssl' => ['cafile' => $config['smtp_ca_file']]];
    }
    $mail->CharSet = PHPMailer::CHARSET_UTF8;
    $mail->setFrom(CONTACT_ADDRESS, 'Korsgaard Copenhagen');
    $mail->addAddress(CONTACT_ADDRESS);
    $mail->addReplyTo($fields['email'], $fields['name']);
    $mail->Subject = 'Kontakt / Contact — Korsgaard Copenhagen';
    $mail->Body = "Navn / Name: {$fields['name']}\nE-mail: {$fields['email']}\n\n{$fields['message']}";
    if (!$mail->send()) throw new RuntimeException('Sending failed.');
}
