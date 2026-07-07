<?php
require_once '../../../core/config/database.php';
require_once '../../../models/project_model.php';

header('Content-Type: application/json');

try {
    $projects = getAllProjects();

    // Enrich each project with its tech stack
    foreach ($projects as &$project) {
        $techStacks = getProjectTechStacks($project['id'], true);
        $project['tech_stacks'] = $techStacks;

        // Parse tags if stored as JSON string
        if (!empty($project['tags'])) {
            $decoded = json_decode($project['tags'], true);
            $project['tags'] = is_array($decoded) ? $decoded : explode(',', $project['tags']);
        } else {
            $project['tags'] = [];
        }
    }
    unset($project);

    echo json_encode(['success' => true, 'projects' => $projects]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
