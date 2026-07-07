<?php
require_once __DIR__ . '/../../core/config/database.php';
require_once __DIR__ . '/../../core/helpers/functions.php';

// Try to add an audit log manually
addAuditLog(1, 'test_action', 'test_entity', 1, 'Testing fixed columns from command line');

echo "Test executed. Check database for insertion.\n";
