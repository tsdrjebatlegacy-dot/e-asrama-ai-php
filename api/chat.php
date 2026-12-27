<?php
declare(strict_types=1);
require dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');

function out(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    out(['error' => 'Kaedah tidak dibenarkan.'], 405);
}

$in = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($in) || !csrf_check($in['csrf'] ?? null)) {
    out(['error' => 'Sesi tidak sah. Sila muat semula halaman.'], 403);
}

$message = trim((string)($in['message'] ?? ''));
if ($message === '' || mb_strlen($message) > 1000) {
    out(['error' => 'Mesej kosong atau terlalu panjang (maksimum 1000 aksara).'], 422);
}

$apiKey = (string)cfg('gemini_api_key', '');
if ($apiKey === '') {
    out(['error' => 'Chat AI belum dikonfigurasi oleh pentadbir.'], 503);
}

// Had kadar ringkas berasaskan sesi: N soalan setiap 10 minit.
$limit = (int)cfg('chat_rate_limit', 20);
$now = time();
$hits = array_filter($_SESSION['chat_hits'] ?? [], fn($t) => $t > $now - 600);
if (count($hits) >= $limit) {
    out(['error' => 'Terlalu banyak soalan. Sila cuba lagi dalam beberapa minit.'], 429);
}
$hits[] = $now;
$_SESSION['chat_hits'] = $hits;

require dirname(__DIR__) . '/includes/prompt.php';

$model = preg_replace('/[^a-zA-Z0-9.\-]/', '', (string)cfg('gemini_model', 'gemini-2.5-flash'));
$payload = [
    'systemInstruction' => ['parts' => [['text' => SYSTEM_PROMPT]]],
    'contents' => [['role' => 'user', 'parts' => [['text' => $message]]]],
    'generationConfig' => ['temperature' => 0.7],
];

$ch = curl_init("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent");
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'x-goog-api-key: ' . $apiKey],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE),
]);
$raw = curl_exec($ch);
$status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

$data = is_string($raw) ? json_decode($raw, true) : null;
$text = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
if ($status !== 200 || !is_string($text)) {
    error_log('Gemini error HTTP ' . $status);
    out(['error' => 'Maaf, sistem AI sedang mengalami gangguan teknikal. Sila cuba sebentar lagi.'], 502);
}

// Buang simbol markdown supaya paparan teks kemas.
$text = trim(preg_replace('/[#*|]/', '', $text));
out(['reply' => $text]);
