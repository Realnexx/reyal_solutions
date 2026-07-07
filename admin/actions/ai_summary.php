<?php
/**
 * AI Summary Action — Accomplishment Reports
 * Generates a professional narrative summary using OpenRouter (Qwen3 free model).
 */

require_once '../components/auth_check_api.php';
require_once '../../models/accomplishment_model.php';
require_once '../../core/helpers/functions.php';
require_once '../../core/config/openrouter_config.php';

header('Content-Type: application/json');

if (!hasPermission('accomplishments.view')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$startDate = sanitizeInput($_POST['start_date'] ?? '', 'string');
$endDate = sanitizeInput($_POST['end_date'] ?? '', 'string');
$projectId = sanitizeInput($_POST['project_id'] ?? '', 'string');

if (empty($startDate) || empty($endDate)) {
    echo json_encode(['success' => false, 'message' => 'Start date and End date are required.']);
    exit;
}

// -- Fetch accomplishment data from DB --
$conn = getDBConnection();

$sql = "SELECT a.*, p.name as project_name
           FROM accomplishments a
           LEFT JOIN projects p ON a.project_id = p.id
           WHERE a.is_deleted = 0
             AND a.report_date >= ?
             AND a.report_date <= ?";
$params = [$startDate . " 00:00:00", $endDate . " 23:59:59"];
$types = "ss";

if (!empty($projectId)) {
    $sql .= " AND a.project_id = ?";
    $params[] = (int) $projectId;
    $types .= "i";
}
$sql .= " ORDER BY a.report_date ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

$accomplishments = [];
while ($row = $result->fetch_assoc()) {
    $accomplishments[] = $row;
}
$stmt->close();
$conn->close();

if (empty($accomplishments)) {
    echo json_encode(['success' => false, 'message' => 'No accomplishments found for the selected period.']);
    exit;
}

// -- Build a structured text block for the prompt --
$periodLabel = date('F j, Y', strtotime($startDate));
if ($startDate !== $endDate) {
    $periodLabel .= ' to ' . date('F j, Y', strtotime($endDate));
}

$totalTasks = count($accomplishments);
$statusCounts = [];
$projectNames = [];

// Group by project
$grouped = [];
foreach ($accomplishments as $acc) {
    $key = $acc['project_name'] ?: 'General / Uncategorized';
    $grouped[$key][] = $acc;
    $projectNames[$key] = true;

    $st = $acc['status'] ?: 'Unknown';
    $statusCounts[$st] = ($statusCounts[$st] ?? 0) + 1;
}

// Build item list text
$itemsText = '';
foreach ($grouped as $projName => $items) {
    $itemsText .= "\n### Project: {$projName}\n";
    foreach ($items as $i => $item) {
        $num = $i + 1;
        $date = date('M j, Y', strtotime($item['report_date']));
        $itemsText .= "  {$num}. [{$date}] {$item['title']}: {$item['description']} — Status: {$item['status']}\n";
    }
}

$statusSummary = '';
foreach ($statusCounts as $st => $cnt) {
    $statusSummary .= "{$cnt} {$st}, ";
}
$statusSummary = rtrim($statusSummary, ', ');
$projectCount = count($grouped);

// -- Build structured per-project data for the prompt --
$projectBlocks = '';
foreach ($grouped as $projName => $items) {
    $titles = array_map(fn($i) => trim($i['title'] ?: $i['description']), $items);
    $descList = implode(', ', array_filter($titles));

    $dates = array_column($items, 'report_date');
    $started = date('F j, Y', strtotime(min($dates)));
    $ended = date('F j, Y', strtotime(max($dates)));

    $statuses = array_column($items, 'status');
    $statusCount = array_count_values($statuses);
    arsort($statusCount);
    $dominantStatus = array_key_first($statusCount);

    $projectBlocks .= "PROJECT: {$projName}\n";
    $projectBlocks .= "TASKS: {$descList}\n";
    $projectBlocks .= "DATE STARTED: {$started}\n";
    $projectBlocks .= "DATE COMPLETED: {$ended}\n";
    $projectBlocks .= "STATUS: {$dominantStatus}\n\n";
}

// -- Build the prompt --
$prompt = <<<PROMPT
You are a formal government/corporate report writer. Format the data below into an official ACCOMPLISHMENT SUMMARY REPORT.

Reporting Period: {$periodLabel}

Project Data:
{$projectBlocks}
STRICT OUTPUT FORMAT — follow this EXACTLY, no deviation:

ACCOMPLISHMENT SUMMARY REPORT
REPORTING PERIOD: [PERIOD IN UPPERCASE, e.g. APRIL 1, 2026 - APRIL 30, 2026]

[For EACH project, output this block:]
NAME: [PROJECT NAME] MODULES
DESCRIPTION: [Rewrite the TASKS into a clean, comma-separated list of formal accomplishment descriptions.]
DATE STARTED: [Date]
DATE COMPLETED: [Date]
STATUS: [Status]

Rules:
- Output ONLY the report text. No preamble, no explanations, no markdown symbols.
- Use ALL CAPS for NAME values and section headers only.
- Dates stay in "Month D, YYYY" format (e.g. April 1, 2026).
- STATUS is one word: Completed, Active, Pending, or In Progress.
- Leave one blank line between project blocks.
PROMPT;

// -- Call OpenRouter API --
$apiKey = OPENROUTER_API_KEY;

if (empty($apiKey) || $apiKey === 'YOUR_OPENROUTER_API_KEY_HERE') {
    echo json_encode(['success' => false, 'message' => 'OpenRouter API key is not configured. Please update core/config/openrouter_config.php.']);
    exit;
}

$payload = json_encode([
    'model' => OPENROUTER_MODEL,
    'messages' => [['role' => 'user', 'content' => $prompt]],
    'max_tokens' => 1500,
    'temperature' => 0.3,
]);

$ch = curl_init('https://openrouter.ai/api/v1/chat/completions');
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_TIMEOUT => 120,
    CURLOPT_CONNECTTIMEOUT => 15,
    CURLOPT_HTTPHEADER => [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey,
        'HTTP-Referer: ' . OPENROUTER_SITE_URL,
        'X-Title: ' . OPENROUTER_SITE_NAME,
    ],
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlError = curl_error($ch);
curl_close($ch);

if ($curlError) {
    echo json_encode(['success' => false, 'message' => 'Network error: ' . $curlError]);
    exit;
}

$data = json_decode($response, true);

if ($httpCode !== 200 || empty($data['choices'][0]['message']['content'])) {
    $errMsg = $data['error']['message'] ?? ('Unexpected response from AI (HTTP ' . $httpCode . ').');
    echo json_encode(['success' => false, 'message' => $errMsg]);
    exit;
}

$summary = trim($data['choices'][0]['message']['content']);

// Strip any <think>...</think> reasoning blocks that Qwen3 may include
$summary = preg_replace('/<think>[\s\S]*?<\/think>/i', '', $summary);
$summary = trim($summary);

echo json_encode([
    'success' => true,
    'summary' => $summary,
    'meta' => [
        'model' => OPENROUTER_MODEL,
        'period' => $periodLabel,
        'tasks' => $totalTasks,
    ]
]);
?>