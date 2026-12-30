<?php
// save-encounter.php
// Minimal self-hosted endpoint to persist combat encounter JSON snapshots to disk.

declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed. Use POST.']);
    exit;
}

$rawBody = file_get_contents('php://input');
if ($rawBody === false || trim($rawBody) === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Empty request body.']);
    exit;
}

$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload.']);
    exit;
}

$encounter = isset($payload['encounter']) && is_array($payload['encounter'])
    ? $payload['encounter']
    : $payload;

$rawLabel = isset($encounter['label']) ? (string) $encounter['label'] : 'encounter';
$safeSlug = preg_replace('/[^a-zA-Z0-9_-]+/', '-', $rawLabel);
$safeSlug = trim((string) $safeSlug, '-_');
if ($safeSlug === '') {
    $safeSlug = 'encounter';
}
$safeSlug = substr($safeSlug, 0, 64);

$round = isset($encounter['round']) ? (int) $encounter['round'] : 1;
$storageDir = __DIR__ . DIRECTORY_SEPARATOR . 'encounters';

if (!is_dir($storageDir) && !mkdir($storageDir, 0755, true) && !is_dir($storageDir)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to create encounters directory.']);
    exit;
}

$filename = sprintf('%s-r%d-%s.json', $safeSlug, max(1, $round), gmdate('Ymd-His'));
$filepath = $storageDir . DIRECTORY_SEPARATOR . basename($filename);

$record = [
    'savedAt' => gmdate('c'),
    'label' => $rawLabel !== '' ? $rawLabel : 'Untitled Encounter',
    'encounter' => $encounter,
];

$encoded = json_encode($record, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
if ($encoded === false || file_put_contents($filepath, $encoded, LOCK_EX) === false) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Failed to write encounter file.']);
    exit;
}

http_response_code(200);
echo json_encode([
    'ok' => true,
    'file' => 'encounters/' . basename($filepath),
    'label' => $record['label'],
    'round' => max(1, $round),
]);