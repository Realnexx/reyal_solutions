<?php
$file = 'C:/xampp/htdocs/reyal_solutions/admin/actions/products_actions.php';
$content = file_get_contents($file);

// Remove the duplicated/leftover tail that appeared after the new block
// The unwanted tail starts after the clean closing } of our new block
$broken_tail = "} else {\r\n            echo json_encode([]);\r\n        }\r\n    } else {\r\n        echo json_encode(['error' => 'Sync script not found']);\r\n    }\r\n    \r\n} else {\r\n    echo json_encode(['success' => false, 'message' => 'Invalid action']);\r\n}";

$clean_ending = "} else {\n    echo json_encode(['success' => false, 'message' => 'Invalid action']);\n}";

if (strpos($content, $broken_tail) !== false) {
    $content = str_replace($broken_tail, $clean_ending, $content);
    file_put_contents($file, $content);
    echo "Fixed successfully.\n";
} else {
    // Try with LF only
    $broken_tail_lf = "} else {\n            echo json_encode([]);\n        }\n    } else {\n        echo json_encode(['error' => 'Sync script not found']);\n    }\n    \n} else {\n    echo json_encode(['success' => false, 'message' => 'Invalid action']);\n}";
    if (strpos($content, $broken_tail_lf) !== false) {
        $content = str_replace($broken_tail_lf, $clean_ending, $content);
        file_put_contents($file, $content);
        echo "Fixed (LF variant) successfully.\n";
    } else {
        // Dump the tail for debugging
        echo "Pattern not found. Last 500 chars:\n";
        echo substr($content, -500);
    }
}
