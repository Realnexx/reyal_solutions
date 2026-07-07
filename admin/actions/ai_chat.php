<?php
/**
 * AI Chat Action
 * Handles conversational prompts using OpenRouter.
 */

require_once '../components/auth_check_api.php';
require_once '../../core/helpers/functions.php';
require_once '../../core/config/openrouter_config.php';
require_once '../../models/accomplishment_model.php';
require_once '../../models/project_model.php';
require_once '../../models/user_model.php';

header('Content-Type: application/json');

if (!hasPermission('accomplishments.view')) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);
$message = sanitizeInput($input['message'] ?? '', 'string');
$history = $input['history'] ?? [];

if (empty($message)) {
    echo json_encode(['success' => false, 'message' => 'Message is empty']);
    exit;
}

// -- Fetch System Context --
$conn = getDBConnection();

// Counts
$totalAccRepo = $conn->query("SELECT COUNT(*) as count FROM accomplishments WHERE is_deleted = 0")->fetch_assoc()['count'];
$totalProj = $conn->query("SELECT COUNT(*) as count FROM projects WHERE deleted_at IS NULL")->fetch_assoc()['count'];
$totalUsers = $conn->query("SELECT COUNT(*) as count FROM users WHERE deleted_at IS NULL")->fetch_assoc()['count'];

// Active Projects
$projects = getAllProjects();
$projectList = [];
foreach ($projects as $p) {
    if ($p['status'] !== 'Completed' && $p['status'] !== 'Cancelled') {
        $projectList[] = "- {$p['name']} ({$p['status']}, {$p['progress_percentage']}% complete)";
    }
}
$projectContext = !empty($projectList) ? implode("\n", array_slice($projectList, 0, 10)) : "No active projects found.";

// Recent Accomplishments
$recentAcc = array_slice(getAllAccomplishments(), 0, 10);
$accContextList = [];
foreach ($recentAcc as $a) {
    $date = date('M j, Y', strtotime($a['report_date']));
    $desc = $a['description'] ? ": " . $a['description'] : "";
    $accContextList[] = "- [{$date}] {$a['title']}{$desc} (Project: " . ($a['project_name'] ?: 'General') . ") [Status: {$a['status']}]";
}
$accContext = !empty($accContextList) ? implode("\n", $accContextList) : "No recent accomplishments recorded.";

$conn->close();

$systemContext = "SYSTEM CONTEXT:\n";
$systemContext .= "- Total Users: {$totalUsers}\n";
$systemContext .= "- Total Projects: {$totalProj}\n";
$systemContext .= "- Total Accomplishment Reports: {$totalAccRepo}\n\n";
$systemContext .= "ACTIVE PROJECTS (up to 10):\n{$projectContext}\n\n";
$systemContext .= "RECENT ACCOMPLISHMENTS (last 10):\n{$accContext}\n";

// -- Build the messages array for OpenRouter --
$systemPrompt = "You are a helpful and professional AI assistant for Reyal Solutions, an administrative system. You assist users with their queries, report generation, and system navigation. 

Use the following real-time system context to answer questions about users, projects, and accomplishments when relevant:

{$systemContext}

OUTPUT GUIDELINES:
1. When presenting a list of accomplishments or projects, ALWAYS use a Markdown Table for better readability.
2. For accomplishments, include columns for Date, Accomplishment Summary, Project, and Status.
3. **IMPORTANT**: Ensure the **Accomplishment Summary** is FULLY displayed. Do NOT truncate, shorten, or use ellipses (...) in the descriptions. Provide the complete detail as stored in the system.
4. Use bold text for headers and important metrics.
5. Keep your responses professional and helpful. 
6. You are powered by the same engine that generates accomplishment summaries.";

$messages = [
    [
        'role' => 'system',
        'content' => $systemPrompt
    ]
];

// Add history
foreach ($history as $msg) {
    $messages[] = [
        'role' => $msg['role'],
        'content' => $msg['content']
    ];
}

// Add current message
$messages[] = [
    'role' => 'user',
    'content' => $message
];

// -- Call OpenRouter API --
$apiKey = OPENROUTER_API_KEY;

if (empty($apiKey) || $apiKey === 'YOUR_OPENROUTER_API_KEY_HERE') {
    echo json_encode(['success' => false, 'message' => 'OpenRouter API key is not configured.']);
    exit;
}

$payload = json_encode([
    'model' => OPENROUTER_MODEL,
    'messages' => $messages,
    'max_tokens' => 1000,
    'temperature' => 0.7,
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

$reply = trim($data['choices'][0]['message']['content']);

// Strip any <think> blocks
$reply = preg_replace('/<think>[\s\S]*?<\/think>/i', '', $reply);
$reply = trim($reply);

echo json_encode([
    'success' => true,
    'reply' => $reply
]);
?>