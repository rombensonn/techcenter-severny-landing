<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$configPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'config.php';
if (is_file($configPath)) {
    require_once $configPath;
}

if (!defined('TELEGRAM_BOT_TOKEN')) {
    define('TELEGRAM_BOT_TOKEN', '');
}
if (!defined('TELEGRAM_CHAT_ID')) {
    define('TELEGRAM_CHAT_ID', '');
}
if (!defined('LEAD_WEBHOOK_URL')) {
    define('LEAD_WEBHOOK_URL', '');
}
if (!defined('SITE_NAME')) {
    define('SITE_NAME', 'Техцентр Северный');
}

function respond(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function clean_text(mixed $value, int $maxLength): string
{
    $text = trim((string) $value);
    $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text) ?? '';
    $text = preg_replace('/[ \t]+/u', ' ', $text) ?? '';

    if (function_exists('mb_substr')) {
        return mb_substr($text, 0, $maxLength, 'UTF-8');
    }

    return substr($text, 0, $maxLength);
}

function input_value(string $key, int $maxLength): string
{
    return clean_text($_POST[$key] ?? '', $maxLength);
}

function is_configured(string $value): bool
{
    $value = trim($value);
    return $value !== '' && !str_starts_with($value, 'CHANGE_ME');
}

function post_json(string $url, array $payload): bool
{
    $body = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if ($body === false) {
        return false;
    }

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 8,
        ]);
        curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        return $error === '' && $status >= 200 && $status < 300;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/json\r\n",
            'content' => $body,
            'timeout' => 8,
            'ignore_errors' => true,
        ],
    ]);

    $result = @file_get_contents($url, false, $context);
    return $result !== false;
}

function post_form(string $url, array $payload): bool
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 8,
        ]);
        curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        return $error === '' && $status >= 200 && $status < 300;
    }

    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content' => http_build_query($payload),
            'timeout' => 8,
            'ignore_errors' => true,
        ],
    ]);

    $result = @file_get_contents($url, false, $context);
    return $result !== false;
}

function log_lead_error(string $message): void
{
    $dir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
    if (!is_dir($dir)) {
        return;
    }

    $line = json_encode([
        'time' => date(DATE_ATOM),
        'message' => $message,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    if ($line !== false) {
        @file_put_contents($dir . DIRECTORY_SEPARATOR . 'errors.log', $line . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond([
        'ok' => false,
        'message' => 'Метод не поддерживается. Отправьте заявку через форму.',
    ], 405);
}

if (input_value('website', 120) !== '') {
    respond([
        'ok' => true,
        'message' => 'Заявка принята. Мы свяжемся с вами в рабочее время.',
    ]);
}

$lead = [
    'id' => bin2hex(random_bytes(8)),
    'site' => SITE_NAME,
    'created_at' => date(DATE_ATOM),
    'name' => input_value('name', 80),
    'phone' => input_value('phone', 40),
    'car' => input_value('car', 120),
    'service' => input_value('service', 180),
    'preferred_time' => input_value('preferred_time', 120),
    'comment' => input_value('comment', 700),
    'page_url' => input_value('page_url', 300),
    'referrer' => input_value('referrer', 300),
    'utm_source' => input_value('utm_source', 120),
    'utm_medium' => input_value('utm_medium', 120),
    'utm_campaign' => input_value('utm_campaign', 160),
    'utm_content' => input_value('utm_content', 160),
    'utm_term' => input_value('utm_term', 160),
    'ip' => clean_text($_SERVER['REMOTE_ADDR'] ?? '', 64),
    'user_agent' => clean_text($_SERVER['HTTP_USER_AGENT'] ?? '', 240),
];

$errors = [];
$phoneDigits = preg_replace('/\D+/', '', $lead['phone']) ?? '';

if ($lead['phone'] === '' || strlen($phoneDigits) < 10 || strlen($phoneDigits) > 15) {
    $errors['phone'] = 'Укажите телефон, чтобы менеджер мог связаться с вами.';
}

if ($lead['service'] === '') {
    $errors['service'] = 'Опишите услугу или симптом.';
}

if (!isset($_POST['consent']) || (string) $_POST['consent'] === '') {
    $errors['consent'] = 'Нужно согласие на обработку персональных данных.';
}

if ($errors !== []) {
    respond([
        'ok' => false,
        'message' => 'Проверьте обязательные поля.',
        'errors' => $errors,
    ], 422);
}

$storageDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'storage';
if (!is_dir($storageDir) && !mkdir($storageDir, 0755, true) && !is_dir($storageDir)) {
    respond([
        'ok' => false,
        'message' => 'Не удалось сохранить заявку. Позвоните нам: +7 (985) 522-30-20.',
    ], 500);
}

$jsonLine = json_encode($lead, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($jsonLine === false || @file_put_contents($storageDir . DIRECTORY_SEPARATOR . 'leads.jsonl', $jsonLine . PHP_EOL, FILE_APPEND | LOCK_EX) === false) {
    log_lead_error('Cannot write lead to storage');
    respond([
        'ok' => false,
        'message' => 'Не удалось сохранить заявку. Позвоните нам: +7 (985) 522-30-20.',
    ], 500);
}

$notification = [
    'site' => $lead['site'],
    'name' => $lead['name'],
    'phone' => $lead['phone'],
    'car' => $lead['car'],
    'service' => $lead['service'],
    'preferred_time' => $lead['preferred_time'],
    'comment' => $lead['comment'],
    'page_url' => $lead['page_url'],
    'referrer' => $lead['referrer'],
    'utm' => [
        'source' => $lead['utm_source'],
        'medium' => $lead['utm_medium'],
        'campaign' => $lead['utm_campaign'],
        'content' => $lead['utm_content'],
        'term' => $lead['utm_term'],
    ],
    'created_at' => $lead['created_at'],
    'technical_ip' => $lead['ip'],
];

$configuredChannels = 0;
$failedChannels = 0;

if (is_configured(TELEGRAM_BOT_TOKEN) && is_configured(TELEGRAM_CHAT_ID)) {
    $configuredChannels++;
    $telegramText = "Новая заявка: {$lead['site']}\n"
        . "Имя: " . ($lead['name'] !== '' ? $lead['name'] : 'не указано') . "\n"
        . "Телефон: {$lead['phone']}\n"
        . "Автомобиль: " . ($lead['car'] !== '' ? $lead['car'] : 'не указан') . "\n"
        . "Услуга/симптом: {$lead['service']}\n"
        . "Удобное время: " . ($lead['preferred_time'] !== '' ? $lead['preferred_time'] : 'не указано') . "\n"
        . "Комментарий: " . ($lead['comment'] !== '' ? $lead['comment'] : 'нет') . "\n"
        . "Страница: {$lead['page_url']}\n"
        . "Referrer: {$lead['referrer']}\n"
        . "UTM: {$lead['utm_source']} / {$lead['utm_medium']} / {$lead['utm_campaign']} / {$lead['utm_content']} / {$lead['utm_term']}\n"
        . "Дата: {$lead['created_at']}";

    $telegramOk = post_form('https://api.telegram.org/bot' . TELEGRAM_BOT_TOKEN . '/sendMessage', [
        'chat_id' => TELEGRAM_CHAT_ID,
        'text' => $telegramText,
        'disable_web_page_preview' => '1',
    ]);

    if (!$telegramOk) {
        $failedChannels++;
        log_lead_error('Telegram notification failed');
    }
}

if (is_configured(LEAD_WEBHOOK_URL)) {
    $configuredChannels++;
    if (!post_json(LEAD_WEBHOOK_URL, $notification)) {
        $failedChannels++;
        log_lead_error('Webhook notification failed');
    }
}

$message = 'Заявка принята. Менеджер свяжется, уточнит задачу, ориентир по времени и стоимости.';
if ($configuredChannels > 0 && $failedChannels === $configuredChannels) {
    $message = 'Заявка сохранена. Канал уведомлений временно недоступен, поэтому можно также позвонить: +7 (985) 522-30-20.';
}

respond([
    'ok' => true,
    'message' => $message,
]);

