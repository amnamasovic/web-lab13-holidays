<?php
require __DIR__ . '/../../vendor/autoload.php';

use App\HolidayClient;
use App\Holidays;

header('Content-Type: application/json');

$country = $_GET['country'] ?? 'BA';
if (!in_array($country, ['BA', 'HR', 'DE'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Unknown country.']);
    exit;
}

try {
    $raw = (new HolidayClient())->get($country, date('Y'));
    echo json_encode(Holidays::summarize($raw));
} catch (Throwable $e) {
    http_response_code(502);
    echo json_encode(['error' => $e->getMessage()]);
}
