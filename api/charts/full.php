<?php
// api/charts/full.php - REST JSON API for POST /api/charts/full (South Indian Rasi & Navamsa D9)
declare(strict_types=1);

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../helpers/KundaliEngine.php';

$input = Response::getJsonInput();
if (empty($input) && !empty($_GET)) {
    $input = $_GET;
}

$chart = KundaliEngine::calculateFullChart($input);

http_response_code(200);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(array_merge([
    'ok'      => true,
    'success' => true,
    'message' => 'Full South Indian Rasi & Navamsa chart computed.',
], $chart), JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
