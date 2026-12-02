<?php
// api/kundali/generate.php - Vedic Birth Chart & Kundali JSON Generator Endpoint
declare(strict_types=1);

require_once __DIR__ . '/../../helpers/Response.php';
require_once __DIR__ . '/../../helpers/KundaliEngine.php';

$input = Response::getJsonInput();
if (empty($input) && !empty($_GET)) {
    $input = $_GET;
}

$kundali = KundaliEngine::calculate($input);

Response::json(true, 'Kundali generated successfully.', $kundali);
