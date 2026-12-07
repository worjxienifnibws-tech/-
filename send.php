<?php
header('Content-Type: application/json; charset=utf-8');

// ⚠️ ВПИШИТЕ СВОИ ДАННЫЕ:
$BOT_TOKEN = '8433673351:AAHfJ07jW_HDQc__XlOYOU3iXKh1FWZ-lY0';
$CHAT_ID   = '7223856630';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    echo json_encode(['ok' => false, 'error' => 'Bad request']);
    exit;
}

if (!empty($input['honeypot'])) {
    echo json_encode(['ok' => true]);
    exit;
}

$name    = trim($input['name']    ?? '');
$phone   = trim($input['phone']   ?? '');
$service = trim($input['service'] ?? '');
$comment = trim($input['comment'] ?? '');

if ($name === '' || $phone === '' || $service === '') {
    echo json_encode(['ok' => false, 'error' => 'Заполните обязательные поля']);
    exit;
}

$name    = mb_substr($name, 0, 100);
$phone   = mb_substr($phone, 0, 30);
$service = mb_substr($service, 0, 100);
$comment = mb_substr($comment, 0, 500);

$text = "🌸 <b>Новая заявка с сайта</b>\n\n"
      . "👤 <b>Имя:</b> " . htmlspecialchars($name) . "\n"
      . "📞 <b>Телефон:</b> " . htmlspecialchars($phone) . "\n"
      . "💅 <b>Услуга:</b> " . htmlspecialchars($service) . "\n"
      . ($comment !== '' ? "💬 <b>Комментарий:</b> " . htmlspecialchars($comment) . "\n" : '')
      . "🕐 " . date('d.m.Y H:i');

$url = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
$payload = [
    'chat_id'    => $CHAT_ID,
    'text'       => $text,
    'parse_mode' => 'HTML',
];

$ch = curl_init($url);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($payload),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 10,
]);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($httpCode === 200 && $response !== false) {
    $result = json_decode($response, true);
    if (!empty($result['ok'])) {
        echo json_encode(['ok' => true]);
        exit;
    }
}

echo json_encode(['ok' => false, 'error' => 'Не удалось отправить в Telegram']);