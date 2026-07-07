<?php
require_once 'components/auth_check.php';
require_once '../core/config/database.php';
require_once '../core/helpers/functions.php';

// Check for tasks table existence and create if missing (failsafe)
// Ensure table and all columns exist
$conn = getDBConnection();
$conn->query("CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    project_id INT,
    project_name VARCHAR(255),
    assignee_id INT,
    assignee_name VARCHAR(255),
    status VARCHAR(50) DEFAULT 'Working on it',
    priority VARCHAR(50) DEFAULT 'Medium',
    due_date DATE,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_deleted TINYINT(1) DEFAULT 0
)");

// Failsafe for missing columns in existing table
$columns = ['project_name', 'assignee_name', 'priority', 'due_date', 'is_deleted', 'timeline'];
foreach ($columns as $col) {
  $check = $conn->query("SHOW COLUMNS FROM tasks LIKE '$col'");
  if ($check->num_rows == 0) {
    if ($col == 'is_deleted')
      $conn->query("ALTER TABLE tasks ADD is_deleted TINYINT(1) DEFAULT 0");
    else
      $conn->query("ALTER TABLE tasks ADD $col VARCHAR(255)");
  }
}

// Permission Checks
$can_view = hasPermission('tasks.view');
$can_create = hasPermission('tasks.create');
$can_complete = hasPermission('tasks.complete');
$can_delete = hasPermission('tasks.delete');
$can_edit = hasPermission('tasks.edit');
$can_print = hasPermission('tasks.print');

if (!$can_view) {
    header("Location: dashboard.php?error=unauthorized");
    exit();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tasks Board - Monday.com Style</title>
  <?php include('components/links.php'); ?>
  <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <!-- DataTables CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
  <style>
    :root {
      --monday-blue: #0073ea;
      --monday-done: #00c875;
      --monday-working: #fdab3d;
      --monday-stuck: #df2f4a;
      --monday-text: #323338;
      --monday-light-text: #676879;
      --monday-border: #d0d4db;
      --monday-bg: #f5f6f8;
    }

    body {
      background-color: #fff !important;
      color: var(--monday-text);
      font-family: 'Figtree', sans-serif;
      margin: 0;
    }

    /* Fix SweetAlert z-index for modal */
    .swal2-container {
      z-index: 99999 !important;
    }

    .assignee-item:hover {
      background: #f5f6f8;
    }

    .selected-assignee {
      background: #e1f0ff;
    }

    .selected-assignee:hover {
      background: #cce5ff;
    }

    .body-wrapper {
      background: #fff;
    }


    /* Compact Layout */
    .monday-container {
      padding: 0 40px 40px 40px;
    }

    .monday-tabs {
      display: flex;
      gap: 24px;
      padding: 12px 40px 0;
      border-bottom: 1px solid #e6e9ef;
      margin-bottom: 16px;
    }

    .monday-tab {
      padding-bottom: 8px;
      color: var(--monday-light-text);
      font-weight: 500;
      cursor: pointer;
      position: relative;
      font-size: 14px;
    }

    .monday-tab.active {
      color: var(--monday-blue);
    }

    .monday-tab.active::after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 3px;
      background: var(--monday-blue);
      border-radius: 3px 3px 0 0;
    }

    .monday-toolbar {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 0 40px 16px;
      flex-wrap: wrap;
    }

    /* Batch Action Bar */
    .batch-action-bar {
      position: fixed;
      bottom: 40px;
      left: 50%;
      transform: translateX(-50%) translateY(100px);
      background: #292f4c;
      color: #fff;
      padding: 12px 24px;
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 20px;
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.4);
      z-index: 20000;
      transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      opacity: 0;
      pointer-events: none;
    }

    .batch-action-bar.active {
      transform: translateX(-50%) translateY(0);
      opacity: 1;
      pointer-events: all;
    }

    .batch-count {
      font-weight: 600;
      font-size: 15px;
      background: var(--monday-blue);
      padding: 4px 10px;
      border-radius: 4px;
    }

    .batch-divider {
      width: 1px;
      height: 24px;
      background: rgba(255, 255, 255, 0.2);
    }

    .batch-actions {
      display: flex;
      gap: 16px;
    }

    .batch-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 8px 16px;
      border-radius: 6px;
      cursor: pointer;
      transition: all 0.2s;
      font-size: 14px;
      font-weight: 500;
      border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .batch-btn:hover {
      background: rgba(255, 255, 255, 0.1);
      transform: translateY(-1px);
    }

    .btn-batch-delete {
      color: #ff5a5f;
    }

    .btn-batch-delete:hover {
      background: rgba(255, 90, 95, 0.15);
      border-color: #ff5a5f;
    }

    .batch-close {
      cursor: pointer;
      padding: 6px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #aaa;
    }

    .batch-close:hover {
      background: rgba(255, 255, 255, 0.1);
      color: #fff;
    }

    .btn-new-task-group {
      display: flex;
      border-radius: 4px;
      overflow: hidden;
    }

    .btn-new-task {
      background: var(--monday-blue);
      color: #fff;
      border: none;
      padding: 6px 14px;
      font-size: 14px;
      font-weight: 500;
    }

    .btn-new-task-split {
      background: var(--monday-blue);
      color: #fff;
      border: none;
      border-left: 1px solid rgba(255, 255, 255, 0.2);
      padding: 6px 8px;
      font-size: 14px;
    }

    .toolbar-item {
      display: flex;
      align-items: center;
      gap: 8px;
      color: var(--monday-light-text);
      font-size: 14px;
      cursor: pointer;
      padding: 6px 10px;
      border-radius: 4px;
      transition: background 0.1s;
    }

    .toolbar-item:hover {
      background: #f0f0f0;
    }

    .search-container {
      display: flex;
      align-items: center;
      background: #fff;
      border: 1px solid var(--monday-border);
      border-radius: 4px;
      padding: 0 8px;
      margin-left: 8px;
      width: 100px;
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
      cursor: pointer;
    }

    .search-container:hover {
      background: #f0f0f0;
    }

    .search-container:focus-within {
      width: 240px;
      border-color: var(--monday-blue);
      box-shadow: 0 0 0 2px rgba(0, 115, 234, 0.1);
      background: #fff;
    }

    .search-input {
      border: none;
      outline: none;
      width: 100%;
      font-size: 14px;
      padding: 6px 4px;
      color: var(--monday-text);
      background: transparent;
    }

    .search-icon {
      color: var(--monday-light-text);
      font-size: 16px;
    }

    .no-results {
      padding: 60px 20px;
      text-align: center;
      color: var(--monday-light-text);
      display: none;
    }

    .no-results i {
      font-size: 64px;
      margin-bottom: 16px;
      color: #e6e9ef;
    }

    .no-results h3 {
      font-size: 20px;
      font-weight: 500;
      margin-bottom: 8px;
      color: var(--monday-text);
    }

    .no-results p {
      font-size: 14px;
    }

    /* Dropdown Styles */
    .monday-dropdown {
      position: absolute;
      top: 100%;
      left: 0;
      background: #fff;
      border: 1px solid var(--monday-border);
      border-radius: 8px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
      z-index: 1001;
      width: 260px;
      padding: 12px;
      display: none;
      margin-top: 8px;
    }

    .dropdown-header {
      font-size: 14px;
      font-weight: 600;
      margin-bottom: 12px;
      color: var(--monday-text);
    }

    .person-list {
      max-height: 200px;
      overflow-y: auto;
      margin-bottom: 12px;
    }

    .person-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px;
      border-radius: 4px;
      cursor: pointer;
      font-size: 14px;
      color: var(--monday-text);
      transition: background 0.1s;
    }

    .person-item:hover {
      background: #f0f0f0;
    }

    .person-item.active {
      background: #e5f4ff;
      color: var(--monday-blue);
    }

    .dropdown-footer {
      border-top: 1px solid #e6e9ef;
      padding-top: 12px;
    }

    .btn-save-view {
      width: 100%;
      padding: 8px;
      background: transparent;
      border: 1px solid var(--monday-blue);
      color: var(--monday-blue);
      border-radius: 4px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
    }

    .btn-save-view:hover {
      background: #f0f8ff;
    }

    /* Quick Filters Panel */
    .quick-filters-panel {
      position: absolute;
      top: 100%;
      right: -200px;
      /* Shifted to prevent edge cutoff */
      width: 750px;
      background: #fff;
      border: 1px solid var(--monday-border);
      border-radius: 8px;
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
      z-index: 1002;
      padding: 24px;
      display: none;
      margin-top: 12px;
      text-align: left;
    }

    .qf-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 24px;
    }

    .qf-title-group {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .qf-title {
      font-size: 18px;
      font-weight: 500;
      color: var(--monday-text);
    }

    .qf-stats {
      font-size: 14px;
      color: var(--monday-light-text);
    }

    .qf-actions {
      display: flex;
      gap: 16px;
      align-items: center;
    }

    .qf-clear {
      color: var(--monday-text);
      cursor: pointer;
      font-size: 14px;
    }

    .qf-clear:hover {
      text-decoration: underline;
    }

    .qf-body {
      display: flex;
      gap: 40px;
    }

    .qf-section {
      flex: 1;
      min-width: 0;
    }

    .qf-section-title {
      font-size: 15px;
      font-weight: 600;
      margin-bottom: 16px;
      color: var(--monday-text);
    }

    .qf-columns {
      display: flex;
      gap: 20px;
      overflow-x: auto;
      padding-bottom: 10px;
    }

    .qf-column {
      min-width: 150px;
    }

    .qf-column-name {
      font-size: 13px;
      color: var(--monday-light-text);
      margin-bottom: 8px;
    }

    .qf-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 6px 10px;
      border-radius: 4px;
      background: #f5f6f8;
      margin-bottom: 4px;
      cursor: pointer;
      font-size: 13px;
      color: var(--monday-text);
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    .qf-item:hover {
      background: #e6e9ef;
    }

    .qf-item.active {
      background: #cce5ff;
      color: var(--monday-blue);
    }

    .qf-item-count {
      color: var(--monday-light-text);
      font-size: 11px;
      margin-left: 8px;
    }

    .qf-footer {
      margin-top: 24px;
      border-top: 1px solid #e6e9ef;
      padding-top: 16px;
      display: flex;
      justify-content: flex-end;
    }

    .qf-advanced {
      font-size: 13px;
      color: var(--monday-light-text);
      cursor: pointer;
    }

    .qf-advanced:hover {
      color: var(--monday-text);
    }

    /* Dense Group Styles */
    .monday-group {
      margin-bottom: 32px;
    }

    .group-header {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 8px;
      cursor: pointer;
    }

    .group-title {
      font-size: 18px;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .group-arrow {
      font-size: 12px;
      color: #676879;
      transition: transform 0.2s;
    }

    .group-to-do .group-title {
      color: #0073ea;
    }

    .group-completed .group-title {
      color: #00c875;
    }

    /* Tight Board Grid */
    .monday-board {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      table-layout: fixed;
    }

    .monday-board th {
      border: 1px solid #e6e9ef;
      padding: 8px;
      text-align: center;
      font-weight: 400;
      color: var(--monday-light-text);
      font-size: 13px;
      background: #fff;
      white-space: nowrap;
    }

    .monday-board td {
      border: 1px solid #e6e9ef;
      padding: 0;
      height: 36px;
      vertical-align: middle;
      text-align: center;
      font-size: 14px;
      position: relative;
    }

    .monday-board tr:hover td {
      background-color: #f5f6f8;
    }

    /* Columns */
    .col-marker {
      width: 36px;
      border: none !important;
      position: relative;
    }

    .row-marker {
      width: 6px;
      height: 100%;
      position: absolute;
      left: 0;
      top: 0;
    }

    .group-to-do .row-marker {
      background-color: #0073ea;
    }

    .group-completed .row-marker {
      background-color: #00c875;
    }

    .grip-handle {
      position: absolute;
      right: 4px;
      top: 50%;
      transform: translateY(-50%);
      color: #c5c7d0;
      opacity: 0;
      cursor: grab;
      font-size: 12px;
    }

    .monday-board tr:hover .grip-handle {
      opacity: 1;
    }

    .col-select {
      width: 36px;
    }

    .col-task {
      width: 300px;
      min-width: 300px;
      text-align: left !important;
    }

    .col-updates {
      width: 44px;
      min-width: 44px;
      text-align: center !important;
    }

    .col-owner {
      width: 80px;
      cursor: pointer;
    }

    .owner-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: #5559df;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      font-size: 11px;
      font-weight: 600;
      transition: transform 0.1s;
    }

    .col-owner:hover .owner-avatar {
      transform: scale(1.1);
    }

    .col-status {
      width: 140px;
    }

    .col-date {
      width: 100px;
    }

    .col-timeline {
      width: 140px;
    }

    .col-priority {
      width: 140px;
    }

    .col-desc {
      width: 250px;
      min-width: 250px;
    }

    .col-project {
      width: 180px;
      min-width: 180px;
    }

    .col-created {
      width: 120px;
      min-width: 120px;
    }

    /* DataTables Specific Styling */
    .dataTables_wrapper .dataTables_paginate .paginate_button {
      padding: 2px 8px !important;
      margin-left: 2px !important;
      border-radius: 4px !important;
      border: 1px solid transparent !important;
      font-size: 13px !important;
    }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
      background: var(--monday-blue) !important;
      color: white !important;
      border-color: var(--monday-blue) !important;
    }
    .dataTables_wrapper .dataTables_info {
      font-size: 12px;
      color: var(--monday-light-text);
      padding-top: 15px;
    }
    .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter {
      display: none; /* We use our own search and limit */
    }
    table.dataTable.no-footer {
      border-bottom: none !important;
    }
    .monday-board thead th {
      border-bottom: 1px solid var(--monday-border) !important;
    }
    .dataTables_empty {
      padding: 40px !important;
      color: #999;
      font-size: 14px;
    }
    .btn-status-trigger, .btn-priority-trigger, .btn-project-trigger {
      cursor: pointer;
    }

    /* Cell Content */
    .cell-editable {
      padding: 8px 12px;
      text-align: left;
      outline: none;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
      height: 38px;
      vertical-align: middle;
    }

    .cell-editable:focus {
      background: #fff;
      box-shadow: inset 0 0 0 2px var(--monday-blue);
      text-overflow: clip;
      overflow-x: auto;
    }

    .cell-editable::-webkit-scrollbar {
      display: none;
    }

    .status-block {
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      font-weight: 500;
      cursor: pointer;
    }

    .status-working {
      background-color: #fdab3d;
    }

    .status-done {
      background-color: #00c875;
    }

    .status-stuck {
      background-color: #df2f4a;
    }

    .status-empty {
      background-color: #c4c4c4;
    }

    .status-critical {
      background-color: #579bfc;
    }

    .status-option-item:hover,
    .priority-option-item:hover {
      filter: brightness(0.9);
      transform: scale(1.02);
      transition: all 0.1s;
    }

    .priority-block {
      width: 90%;
      height: 28px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #fff;
      border-radius: 4px;
      font-size: 13px;
      font-weight: 500;
      cursor: pointer;
    }

    .priority-high {
      background-color: #401694;
    }

    .priority-medium {
      background-color: #5559df;
    }

    .priority-low {
      background-color: #579bfc;
    }

    .timeline-bar {
      width: 85%;
      height: 24px;
      margin: 0 auto;
      background: #333;
      color: #fff;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
    }

    /* Custom Tooltip */
    [data-tooltip] {
      position: relative;
    }

    [data-tooltip]::after {
      content: attr(data-tooltip);
      position: absolute;
      bottom: 110%;
      left: 50%;
      transform: translateX(-50%);
      background: #333;
      color: #fff;
      padding: 5px 10px;
      border-radius: 4px;
      font-size: 11px;
      white-space: nowrap;
      opacity: 0;
      visibility: hidden;
      transition: all 0.2s ease;
      z-index: 10000;
      pointer-events: none;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
    }

    [data-tooltip]:hover::after {
      opacity: 1;
      visibility: visible;
      bottom: 125%;
    }

    .project-item {
      padding: 8px 12px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 13px;
      transition: background 0.2s;
    }

    .project-item:hover {
      background: #f5f6f8;
    }

    .project-item.active {
      background: #e5f4ff;
      color: #0073ea;
      font-weight: 600;
    }

    .owner-avatar {
      width: 28px;
      height: 28px;
      border-radius: 50%;
      background: #0086c0;
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto;
      font-size: 11px;
      font-weight: 600;
    }

    .add-row {
      color: var(--monday-light-text);
      text-align: left !important;
      padding-left: 12px !important;
      cursor: pointer;
      font-size: 13px;
    }

    .add-row:hover {
      color: var(--monday-blue);
    }

    /* Support Button */
    .support-llama {
      position: fixed;
      bottom: 24px;
      right: 24px;
      background: #6161ff;
      color: #fff;
      padding: 8px 20px;
      border-radius: 24px;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      z-index: 1000;
      cursor: pointer;
      font-weight: 500;
      font-size: 14px;
    }

    #btnClearPerson {
      background: #f1f1f1;
      border-radius: 50%;
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s;
      cursor: pointer;
      box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    #btnClearPerson:hover {
      background: #f44336;
      color: #fff !important;
      transform: scale(1.15) rotate(90deg);
      box-shadow: 0 2px 6px rgba(244, 67, 54, 0.3);
    }

    .person-filter-active {
      padding-right: 40px !important;
      background-color: #e5f4ff !important;
      border-color: var(--monday-blue) !important;
    }

    .hidden-col {
      display: none !important;
    }

    /* Slide Modal */
    .task-side-modal {
      position: fixed;
      top: 0;
      right: -800px;
      width: 800px;
      height: 100vh;
      background: #fff;
      box-shadow: -5px 0 15px rgba(0, 0, 0, 0.1);
      z-index: 2000;
      transition: right 0.3s cubic-bezier(0.4, 0, 0.2, 1);
      display: flex;
      flex-direction: column;
    }

    .task-side-modal.active {
      right: 0;
    }

    .modal-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background: rgba(0, 0, 0, 0.3);
      z-index: 1999;
      display: none;
    }

    .modal-overlay.active {
      display: block;
    }

    .modal-header {
      padding: 24px;
      border-bottom: 1px solid #eee;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .modal-body {
      flex: 1;
      overflow-y: auto;
      padding: 24px;
    }

    /* Hover Button in Task Column */
    .col-task {
      position: relative;
    }

    .btn-open-task {
      position: absolute;
      right: 8px;
      top: 50%;
      transform: translateY(-50%);
      background: #fff;
      border: 1px solid #eee;
      padding: 4px 10px;
      border-radius: 4px;
      font-size: 12px;
      color: var(--monday-blue);
      cursor: pointer;
      display: none;
      align-items: center;
      gap: 4px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
      z-index: 5;
    }

    .col-task:hover .btn-open-task {
      display: flex;
    }

    .btn-open-task:hover {
      background: #f5f6f8;
      border-color: var(--monday-blue);
    }

    #modalTaskTitle:focus {
      background: #fff;
      border-color: var(--monday-blue) !important;
      box-shadow: 0 0 0 2px rgba(0, 115, 235, 0.1);
    }

    /* Update Composer */
    .update-composer {
      border: 1px solid #d0d4e4;
      border-radius: 8px;
      padding: 0;
      margin-bottom: 24px;
      transition: border-color 0.2s;
      position: relative;
    }

    .update-composer:focus-within {
      border-color: var(--monday-blue);
    }

    .update-input {
      width: 100%;
      min-height: 100px;
      padding: 16px;
      outline: none;
      font-family: 'Inter', sans-serif;
      font-size: 14px;
      line-height: 1.6;
      color: #333;
      background: #fff;
      border-radius: 8px 8px 0 0;
    }

    .update-toolbar {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 16px;
      border-top: 1px solid #eee;
      background: #fcfcfc;
      border-bottom-left-radius: 8px;
      border-bottom-right-radius: 8px;
    }

    .update-actions-left {
      display: flex;
      gap: 16px;
      color: #676879;
      font-size: 18px;
    }

    .update-actions-left i {
      cursor: pointer;
    }

    .update-actions-left i:hover {
      color: var(--monday-blue);
    }

    /* Split Update Button */
    .split-update-btn-group {
      display: none;
      /* Shown on focus via JS */
      align-items: center;
      position: relative;
    }

    .btn-update-main {
      background: var(--monday-blue);
      color: #fff;
      border: none;
      padding: 8px 16px;
      border-top-left-radius: 4px;
      border-bottom-left-radius: 4px;
      font-weight: 500;
      font-size: 14px;
      cursor: pointer;
      transition: background 0.2s;
    }

    .btn-update-main:hover {
      background: #4b4dbf;
    }

    .btn-update-split {
      background: #4b4dbf;
      color: #fff;
      border: none;
      padding: 8px 8px;
      border-top-right-radius: 4px;
      border-bottom-right-radius: 4px;
      font-size: 14px;
      cursor: pointer;
      border-left: 1px solid rgba(255, 255, 255, 0.2);
    }

    .update-schedule-dropdown {
      position: absolute;
      bottom: 110%;
      right: 0;
      background: #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      border-radius: 8px;
      width: 240px;
      display: none;
      z-index: 100;
      overflow: hidden;
      border: 1px solid #eee;
    }

    .schedule-item {
      padding: 12px 16px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      cursor: pointer;
      font-size: 13px;
      color: #333;
      transition: background 0.2s;
    }

    .schedule-item:hover {
      background: #f5f6f8;
    }

    .schedule-item .time {
      color: #999;
      font-size: 11px;
    }
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <?php include 'components/sidebar.php'; ?>
    <div class="body-wrapper">
      <?php include 'components/header.php'; ?>

      <div class="monday-tabs mt-3">
        <div class="monday-tab active">Main table</div>
        <div class="monday-tab">Timeline</div>
        <div class="monday-tab"><i class="ti ti-plus"></i></div>
      </div>

      <div class="monday-toolbar" style="margin-top: 56px">
        <?php if ($can_create): ?>
        <div class="btn-new-task-group">
          <button class="btn-new-task">New task</button>
          <button class="btn-new-task-split"><i class="ti ti-chevron-down"></i></button>
        </div>
        <?php endif; ?>
        <div class="search-container">
          <i class="ti ti-search search-icon"></i>
          <input type="text" class="search-input" id="boardSearch" placeholder="Search on the board">
        </div>
        <div style="position: relative; display: flex; align-items: center;">
          <div class="toolbar-item" id="personFilterBtn"
            style="display: flex; align-items: center; gap: 6px; padding-right: 24px;">
            <div id="personActiveAvatar"
              style="display:none; width:18px; height:18px; border-radius:50%; overflow:hidden; background:var(--monday-blue); color:#fff; display:flex; align-items:center; justify-content:center; font-size:10px;">
            </div>
            <i class="ti ti-user-circle" id="personDefaultIcon"></i>
            <span id="personFilterLabel">Person</span>
          </div>
          <i class="ti ti-x" id="btnClearPerson"
            style="position: absolute; right: 8px; cursor: pointer; display: none; font-size: 14px; color: #666;"></i>
          <div class="monday-dropdown" id="personDropdown">
            <div class="dropdown-header">Filter this board by person</div>
            <div class="person-list" id="personList">
              <div class="person-item active" data-person="">
                <div class="owner-avatar" style="background:#eee;color:#333"><i class="ti ti-users"></i></div>
                <span>All People</span>
              </div>
            </div>
            <div class="dropdown-footer">
              <button class="btn-save-view" id="btnSavePersonView">Save as new view</button>
            </div>
          </div>
        </div>
        <div style="position: relative;">
          <div class="toolbar-item" id="quickFilterBtn"><i class="ti ti-filter"></i> Filter</div>
          <div class="quick-filters-panel" id="quickFiltersPanel">
            <div class="qf-header">
              <div class="qf-title-group">
                <span class="qf-title">Quick filters</span>
                <span class="qf-stats" id="qfStats">Showing all tasks</span>
              </div>
              <div class="qf-actions">
                <span class="qf-clear" id="qfClearAll">Clear all</span>
                <button class="btn-save-view" id="btnSaveQuickFilters" style="width: auto;">Save as new view</button>
              </div>
            </div>
            <div class="qf-body">
              <div class="qf-section">
                <div class="qf-section-title">Recent filters</div>
                <div class="qf-columns" id="qfRecentColumns">
                  <!-- Dynamically populated -->
                </div>
              </div>
              <div class="qf-section">
                <div class="qf-section-title">All columns</div>
                <div class="qf-columns" id="qfAllColumns">
                  <!-- Dynamically populated -->
                </div>
              </div>
            </div>
            <div class="qf-footer">
              <span class="qf-advanced">Switch to advanced filters</span>
            </div>
          </div>
        </div>
        <div style="position: relative;">
          <div class="toolbar-item" id="sortBtn"><i class="ti ti-arrows-sort"></i> Sort</div>
          <div class="monday-dropdown" id="sortDropdown" style="width: 280px;">
            <div class="dropdown-header">Sort by</div>
            <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 12px;">
              <div>
                <label style="font-size: 11px; color: #666; margin-bottom: 4px; display: block;">Column</label>
                <select id="sortColumn" class="form-select form-select-sm" style="font-size: 13px;">
                  <!-- Dynamic Options -->
                </select>
              </div>
              <div>
                <label style="font-size: 11px; color: #666; margin-bottom: 4px; display: block;">Order</label>
                <select id="sortOrder" class="form-select form-select-sm" style="font-size: 13px;">
                  <option value="asc">Ascending (A-Z)</option>
                  <option value="desc">Descending (Z-A)</option>
                </select>
              </div>
            </div>
            <div class="dropdown-footer">
              <button class="btn-save-view" id="btnApplySort" style="width: 100%;">Apply Sort</button>
            </div>
          </div>
        </div>
        <div style="position: relative;">
          <div class="toolbar-item" id="hideBtn"><i class="ti ti-eye-off"></i> Hide</div>
          <div class="monday-dropdown" id="hideDropdown" style="width: 240px;">
            <div class="dropdown-header">Display columns</div>
            <div id="columnToggleList" style="max-height: 250px; overflow-y: auto; margin-bottom: 12px;">
              <!-- Dynamic Checkboxes -->
            </div>
            <div class="dropdown-footer">
              <button class="btn-save-view" id="btnSelectAllCols" style="font-size: 11px; margin-bottom: 4px;">Select
                All</button>
            </div>
          </div>
        </div>
        <div style="position: relative;">
          <div class="toolbar-item" id="groupByBtn"><i class="ti ti-layout-group"></i> Group by</div>
          <div class="monday-dropdown" id="groupByDropdown" style="width: 160px;">
            <div class="dropdown-header">Group by</div>
            <div class="group-by-option" data-group="status"
              style="padding: 10px 12px; cursor: pointer; border-radius: 4px;">Status</div>
            <div class="group-by-option" data-group="project"
              style="padding: 10px 12px; cursor: pointer; border-radius: 4px;">Project</div>
          </div>
        </div>

        <?php if ($can_print): ?>
        <button class="toolbar-item" id="btnPrintTasks" title="Print Tasks" onclick="openPrintPage()" style="border:none; background:none; cursor:pointer; color:inherit;">
          <i class="ti ti-printer" style="font-size: 22px;"></i>
        </button>
        <?php endif; ?>
      </div>
      <div class="monday-container" id="mainBoardsContainer">
        <!-- To-Do Section -->
        <div class="monday-group" id="group-todo">
          <div class="group-header" style="border-left: 6px solid #0073ea;">
            <i class="ti ti-chevron-down group-arrow"></i>
            <span class="group-title">To-Do</span>
          </div>
          <div class="table-responsive">
            <table id="todoTable" class="monday-board table" style="width:100%">
              <thead>
                <tr>
                  <th class="col-marker"></th>
                  <th class="col-select"><input type="checkbox" class="task-checkbox select-all"></th>
                  <th class="col-task">Task</th>
                  <th class="col-updates">Updates</th>
                  <th class="col-owner">Person</th>
                  <th class="col-status">Status</th>
                  <th class="col-date">Due Date</th>
                  <th class="col-timeline">Timeline</th>
                  <th class="col-priority">Priority</th>
                  <th class="col-desc">Description</th>
                  <th class="col-project">Project</th>
                  <th class="col-created">Created At</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

        <!-- Completed Section -->
        <div class="monday-group" id="group-completed" style="margin-top: 40px;">
          <div class="group-header" style="border-left: 6px solid #00c875;">
            <i class="ti ti-chevron-down group-arrow"></i>
            <span class="group-title">Completed</span>
          </div>
          <div class="table-responsive">
            <table id="completedTable" class="monday-board table" style="width:100%">
              <thead>
                <tr>
                  <th class="col-marker"></th>
                  <th class="col-select"><input type="checkbox" class="task-checkbox select-all"></th>
                  <th class="col-task">Task</th>
                  <th class="col-updates">Updates</th>
                  <th class="col-owner">Person</th>
                  <th class="col-status">Status</th>
                  <th class="col-date">Due Date</th>
                  <th class="col-timeline">Timeline</th>
                  <th class="col-priority">Priority</th>
                  <th class="col-desc">Description</th>
                  <th class="col-project">Project</th>
                  <th class="col-created">Created At</th>
                </tr>
              </thead>
              <tbody></tbody>
            </table>
          </div>
        </div>

        <div id="noResults" class="no-results" style="display:none;">
          <i class="ti ti-search"></i>
          <h3>No results found</h3>
          <p>We couldn't find any tasks matching your search. Try a different keyword.</p>
        </div>
      </div>


    </div>

    <!-- Person Picker Dropdown -->
    <div id="assigneePicker" class="monday-dropdown"
      style="display:none; width: 240px; z-index: 10001; position: absolute;">
      <div style="padding: 12px; border-bottom: 1px solid #eee;">
        <input type="text" id="assigneeSearch" placeholder="Search people..."
          style="width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; outline: none; font-size: 13px;">
      </div>
      <div id="assigneeList" style="max-height: 250px; overflow-y: auto; padding: 4px 0;">
        <!-- Populated via JS -->
      </div>
      <div style="padding: 8px; border-top: 1px solid #eee; text-align: center;">
        <button class="btn-clear-assignee"
          style="width: 100%; padding: 6px; border: none; background: #f5f6f8; color: #666; font-size: 12px; border-radius: 4px; cursor: pointer;">Unassign</button>
      </div>
    </div>

    <!-- Status Picker -->
    <div id="statusPicker"
      style="display: none; position: absolute; z-index: 10000; background: #fff; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); width: 160px; padding: 8px; border: 1px solid #eee;">
      <div style="display: grid; gap: 4px;">
        <div class="status-option-item" data-status="Working on it"
          style="background: #fdab3d; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Working on it</div>
        
        <?php if ($can_complete): ?>
        <div class="status-option-item" data-status="Done"
          style="background: #00c875; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Done</div>
        <?php endif; ?>
        <div class="status-option-item" data-status="Stuck"
          style="background: #df2f4a; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Stuck</div>
        <div class="status-option-item" data-status="Not Started"
          style="background: #c4c4c4; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Not Started</div>
        <div class="status-option-item" data-status="Critical"
          style="background: #579bfc; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Critical</div>
      </div>
    </div>

    <!-- Priority Picker -->
    <div id="priorityPicker"
      style="display: none; position: absolute; z-index: 10000; background: #fff; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); width: 160px; padding: 8px; border: 1px solid #eee;">
      <div style="display: grid; gap: 4px;">
        <div class="priority-option-item" data-priority="High"
          style="background: #401694; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          High</div>
        <div class="priority-option-item" data-priority="Medium"
          style="background: #5559df; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Medium</div>
        <div class="priority-option-item" data-priority="Low"
          style="background: #579bfc; color: #fff; padding: 12px; text-align: center; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 13px;">
          Low</div>
      </div>
    </div>

    <!-- Project Picker -->
    <div id="projectPicker"
      style="display: none; position: absolute; z-index: 10000; background: #fff; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,0.15); width: 240px; padding: 12px; border: 1px solid #eee;">
      <div style="margin-bottom: 12px;">
        <input type="text" id="projectSearchInput" placeholder="Search projects..."
          style="width: 100%; padding: 8px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; outline: none;">
      </div>
      <div id="projectPickerList"
        style="max-height: 250px; overflow-y: auto; display: flex; flex-direction: column; gap: 4px;">
        <!-- Populated via JS -->
      </div>
    </div>
    <!-- Task Side Modal -->
    <div class="modal-overlay" id="taskModalOverlay"></div>
    <div class="task-side-modal" id="taskSideModal">
      <div class="modal-header">
        <div style="display: flex; align-items: center; gap: 12px;">
          <i class="ti ti-x" id="btnCloseTaskModal" style="cursor: pointer; font-size: 20px;"></i>
          <div style="display: flex; flex-direction: column;">
            <h4 id="modalTaskTitle"
              style="margin: 0; font-weight: 600; padding: 4px 8px; border-radius: 4px; outline: none; border: 1px solid transparent; transition: all 0.2s;"
              contenteditable="true">Task Details</h4>
            <div id="modalTaskCreatedAt" style="font-size: 11px; color: #999; padding-left: 8px;">Created on: -</div>
          </div>
        </div>
        <div style="display: flex; gap: 16px; align-items: center; color: #666;">
          <i class="ti ti-bell"></i>
          <i class="ti ti-dots"></i>
        </div>
      </div>
      <div class="modal-tabs" style="display: flex; padding: 0 24px; border-bottom: 1px solid #eee;">
        <div class="modal-tab active"
          style="padding: 12px 16px; border-bottom: 2px solid var(--monday-blue); cursor: pointer; color: var(--monday-blue); font-weight: 500;">
          Updates / 1</div>
        <div class="modal-tab" style="padding: 12px 16px; cursor: pointer; color: #666;">Files</div>
        <div class="modal-tab" style="padding: 12px 16px; cursor: pointer; color: #666;">Activity Log</div>
      </div>
      <div class="modal-body">
        <div id="taskModalContent">
          <div class="update-composer">
            <div id="scheduleBadgeContainer" style="display: none; margin-bottom: 12px;"></div>
            <div class="update-input" contenteditable="true" id="taskUpdateInput"></div>
            <div class="update-toolbar">
              <div class="update-actions-left">
                <i class="ti ti-at" title="Mention"></i>
                <i class="ti ti-paperclip" title="Add File"></i>
                <i class="ti ti-mood-smile" title="Add Emoji"></i>
                <i class="ti ti-typography" title="Formatting"></i>
              </div>
              <div class="split-update-btn-group" id="updateBtnGroup">
                <button class="btn-update-main" id="btnPostUpdate">Update</button>
                <button class="btn-update-split" id="btnToggleSchedule"><i class="ti ti-chevron-down"></i></button>
                <div class="update-schedule-dropdown" id="scheduleDropdown">
                  <div class="schedule-item" data-time="tomorrow">
                    <span>Tomorrow</span>
                    <span class="time">9:00 AM</span>
                  </div>
                  <div class="schedule-item" data-time="monday">
                    <span>Monday</span>
                    <span class="time">9:00 AM</span>
                  </div>
                  <div class="schedule-item" data-time="custom">
                    <span>Custom time...</span>
                    <i class="ti ti-clock"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div id="taskUpdatesList"></div>
        </div>
      </div>
    </div>
    <!-- Batch Actions Bar -->
    <div id="batchActionBar" class="batch-action-bar">
      <div class="batch-count">
        <span id="selectedCount">0</span> Selected
      </div>
      <div class="batch-divider"></div>
      <div class="batch-actions">
        <?php if ($can_delete): ?>
        <div class="batch-btn btn-batch-delete">
          <i class="ti ti-trash"></i> Delete
        </div>
        <?php endif; ?>
      </div>
      <div class="batch-close" id="btnCloseBatchBar">
        <i class="ti ti-x"></i>
      </div>
    </div>

    <?php include('components/scripts.php'); ?>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script>
      console.log("Tasks Board JS Loaded");
      const userPermissions = {
        can_view: <?php echo $can_view ? 'true' : 'false'; ?>,
        can_create: <?php echo $can_create ? 'true' : 'false'; ?>,
        can_complete: <?php echo $can_complete ? 'true' : 'false'; ?>,
        can_delete: <?php echo $can_delete ? 'true' : 'false'; ?>,
        can_edit: <?php echo $can_edit ? 'true' : 'false'; ?>,
        can_print: <?php echo $can_print ? 'true' : 'false'; ?>
      };
      let replyToId = null;

      function htmlDecode(input) {
        var e = document.createElement('div');
        e.innerHTML = input;
        return e.childNodes.length === 0 ? "" : e.childNodes[0].nodeValue;
      }

      // Global functions for inline onclick handlers
      window.openTaskModal = function (id) {
        console.log("Global openTaskModal called with ID:", id);

        let task = null;
        if (typeof window.allTasksData !== 'undefined' && window.allTasksData.length > 0) {
          task = window.allTasksData.find(t => t.id == id);
        }

        if (!task) {
          console.warn("Task not found in allTasksData cache, trying DataTables...");
          const row = $(`tr[data-id="${id}"]`);
          if (row.length) {
            try {
              const table = row.closest('table').DataTable();
              task = table.row(row).data();
            } catch (e) {
              console.error("Error getting task from DataTable:", e);
            }
          }
        }

        if (!task) {
          console.error("Task not found for ID:", id);
          Swal.fire({
            title: 'Task Not Found',
            text: 'Could not retrieve task details. Please refresh the page.',
            icon: 'error',
            timer: 2000,
            showConfirmButton: false
          });
          return;
        }

        $('#modalTaskTitle').text(htmlDecode(task.title)).data('id', id);
        
        if (task.created_at) {
          const createdDate = new Date(task.created_at);
          $('#modalTaskCreatedAt').text('Created on: ' + createdDate.toLocaleDateString('en-US', { 
            month: 'short', 
            day: 'numeric', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
          }));
        } else {
          $('#modalTaskCreatedAt').text('Created on: N/A');
        }

        $('#taskSideModal').addClass('active');
        $('#taskModalOverlay').addClass('active');

        // Reset composer
        $('#taskUpdateInput').html('').attr('data-placeholder', 'Write an update...');
        $('#updateBtnGroup').hide();
        replyToId = null;
        $('#replyIndicator').hide();

        window.loadTaskUpdates(id);
      };

      window.loadTaskUpdates = function (id) {
        console.log("Fetching updates for task_id:", id);
        $('#taskUpdatesList').html('<div style="text-align:center;padding:20px;color:#999;"><i class="ti ti-loader rotate"></i> Loading updates...</div>');

        $.ajax({
          url: 'actions/tasks_actions.php',
          type: 'POST',
          dataType: 'json',
          data: { action: 'get_updates', task_id: id },
          success: function (res) {
            console.log("Get updates response:", res);
            if (res.success) {
              if (res.updates.length === 0) {
                $('#taskUpdatesList').html(`
                <div style="text-align:center; margin-top:40px; color:#999;">
                  <img src="https://cdn.monday.com/images/no_updates.svg" style="width:120px; opacity:0.5; margin-bottom:16px;">
                  <p>No updates yet for this task.</p>
                </div>
              `);
                return;
              }

              // Build a tree structure
              const mainUpdates = res.updates.filter(u => !u.parent_id);
              const replies = res.updates.filter(u => u.parent_id);

              let html = '';
              mainUpdates.forEach(upd => {
                html += renderUpdateItem(upd, false);

                // Render nested replies
                const itemReplies = replies.filter(r => r.parent_id == upd.id);
                if (itemReplies.length > 0) {
                  html += `<div style="margin-left: 52px; border-left: 2px solid #eee; padding-left: 16px;">`;
                  itemReplies.forEach(rep => {
                    html += renderUpdateItem(rep, true);
                  });
                  html += `</div>`;
                }
              });
              $('#taskUpdatesList').html(html);
            } else {
              $('#taskUpdatesList').html(`<div style="text-align:center;padding:20px;color:#f44336;">Error: ${res.message || 'Could not load updates'}</div>`);
            }
          },
          error: function (xhr) {
            console.error("loadTaskUpdates AJAX error:", xhr.responseText);
          }
        });
      };

      function renderUpdateItem(upd, isReply) {
        const initials = (upd.user_name || 'U').charAt(0).toUpperCase();
        const date = new Date(upd.created_at).toLocaleString();
        const scheduleHtml = upd.scheduled_at && upd.scheduled_at !== '0000-00-00 00:00:00' ? `
          <div style="margin-top: 10px; display: inline-flex; align-items: center; gap: 6px; padding: 4px 10px; background: #e5f4ff; color: var(--monday-blue); border-radius: 4px; font-size: 11px; font-weight: 600; border: 1px solid rgba(0,115,235,0.1);">
            <i class="ti ti-clock"></i> Scheduled for: ${new Date(upd.scheduled_at).toLocaleString()}
          </div>
        ` : '';

        return `
        <div class="update-item-row" style="display: flex; gap: 12px; margin-top: 24px; padding-top: 24px; border-top: ${isReply ? 'none' : '1px solid #eee'};">
          <div class="owner-avatar" style="width: ${isReply ? '32px' : '40px'}; height: ${isReply ? '32px' : '40px'}; background: var(--monday-blue); color: #fff; display: flex; align-items: center; justify-content: center; border-radius: 50%; font-weight: 600; font-size: ${isReply ? '12px' : '14px'};">
            ${initials}
          </div>
          <div style="flex: 1;">
            <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 4px;">
              <strong style="color: #333; font-size: ${isReply ? '13px' : '14px'};">${upd.user_name}</strong>
              <span style="color: #999; font-size: 11px;">${date}</span>
            </div>
            <div style="color: #333; line-height: 1.5; font-size: 14px;">
              ${upd.content}
            </div>
            ${scheduleHtml}
            <div style="display: flex; gap: 16px; margin-top: 12px; color: #666; font-size: 12px;">
              <span style="cursor: pointer;"><i class="ti ti-thumb-up"></i> Like</span>
              ${!isReply ? `<span style="cursor: pointer;" class="btn-reply-trigger" data-id="${upd.id}" data-user="${upd.user_name}"><i class="ti ti-arrow-back-up"></i> Reply</span>` : ''}
            </div>
            <div id="inlineReplyContainer_${upd.id}" class="inline-reply-box" style="display:none; margin-top:16px; padding: 12px; background: #f9f9f9; border-radius: 8px; border: 1px solid #eee;">
               <div class="inline-reply-input" contenteditable="true" style="min-height: 40px; background: #fff; border: 1px solid #ddd; border-radius: 4px; padding: 8px; outline: none; margin-bottom: 8px;" data-placeholder="Write a reply..."></div>
               <div style="display: flex; justify-content: flex-end; gap: 8px;">
                  <button class="btn-cancel-inline" data-id="${upd.id}" style="padding: 4px 12px; border: none; background: none; color: #666; font-size: 12px; cursor: pointer;">Cancel</button>
                  <button class="btn-post-inline" data-id="${upd.id}" style="padding: 4px 12px; border: none; background: var(--monday-blue); color: #fff; border-radius: 4px; font-size: 12px; cursor: pointer; font-weight: 600;">Post Reply</button>
               </div>
            </div>
          </div>
        </div>`;
      }

      window.closeTaskModal = function () {
        $('#taskSideModal').removeClass('active');
        $('#taskModalOverlay').removeClass('active');
      };

      $(document).ready(function () {
        console.log("Tasks Board JS Started");
        window.allTasksData = [];
        window.updateLocalTaskData = function(id, field, value) {
          if (!window.allTasksData) return;
          const task = window.allTasksData.find(t => t.id == id);
          if (task) {
            const map = {
              'assignee_name': 'assignee',
              'project_name': 'project'
            };
            const localField = map[field] || field;
            task[localField] = value;
            console.log(`Updated local task ${id}: ${localField} = ${value}`);
          }
        };
        let currentSearch = '';
        let currentPerson = '';
        let tempPerson = '';
        let currentGroupBy = 'status'; // Default grouping

        window.userData = [];
        window.activeTaskIdForAssignee = null;

        // Load Suggestions & Populate Person Filter
        $.ajax({
          url: 'actions/get_tasks_meta.php',
          type: 'GET',
          success: function (res) {
            console.log('User Meta Data:', res);
            if (res.success && res.users) {
              window.userData = res.users;
              window.projectData = res.projects || [];
              $('#projectSuggestions').html(res.projects.map(p => `<option value="${p.name}">`).join(''));
              $('#userSuggestions').html(res.users.map(u => `<option value="${u.full_name}">`).join(''));

              const list = $('#personList');
              list.find('.person-item:not([data-person=""])').remove();

              res.users.forEach(u => {
                console.log('Adding User to Dropdown:', u.full_name);
                let avatarSrc = u.profile_pic;
                // Modern path detection
                if (avatarSrc && !avatarSrc.startsWith('http')) {
                  // Try to guess path based on what we found earlier
                  avatarSrc = `assets/images/user/${avatarSrc}`;
                }

                const initials = u.full_name.charAt(0).toUpperCase();
                const avatar = avatarSrc ? `<img src="${avatarSrc}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';" style="width:100%;height:100%;object-fit:cover;"><div class="avatar-fallback" style="display:none;width:100%;height:100%;align-items:center;justify-content:center;">${initials}</div>` : initials;

                list.append(`
                <div class="person-item" data-person="${u.full_name}" data-pic="${u.profile_pic || ''}">
                  <div class="owner-avatar" style="position:relative;overflow:hidden;display:flex;align-items:center;justify-content:center;background:var(--monday-blue);color:#fff;">
                    ${avatarSrc ? avatar : initials}
                  </div>
                  <span>${u.full_name}</span>
                </div>
              `);
              });

              // Use direct click since delegation might be blocked by stopPropagation
              $('.person-item').off('click').on('click', function () {
                $('.person-item').removeClass('active');
                $(this).addClass('active');
                tempPerson = $(this).data('person') || '';
              });

              // Bind click for save button (Restored)
              $('#btnSavePersonView').off('click').on('click', function (e) {
                e.preventDefault(); e.stopPropagation();
                currentPerson = tempPerson;
                renderBoards();
                $('#personDropdown').hide();
                Swal.fire({ title: 'Person Filter Applied', icon: 'success', timer: 1000, showConfirmButton: false });
              });
            }
          },
          error: function (xhr) {
            console.error('AJAX Error fetching meta:', xhr.responseText);
          }
        });

        // Clear Person Filter
        $('#btnClearPerson').click(function (e) {
          e.stopPropagation();
          currentPerson = '';
          tempPerson = '';
          $('.person-item').removeClass('active');
          $('[data-person=""]').addClass('active');
          renderBoards();
        });

        // Person Dropdown Toggle
        $('#personFilterBtn').click(function (e) {
          e.stopPropagation();
          $('#personDropdown').toggle();
        });

        $(document).click(function () { $('#personDropdown').hide(); });
        $('#personDropdown').click(function (e) { e.stopPropagation(); });

        let selectedFilters = { title: [], status: [], priority: [], project: [], person: '' };
        let tempFilters = JSON.parse(JSON.stringify(selectedFilters));

        // Build print URL with active filters and open in new tab
        window.openPrintPage = function() {
          const params = new URLSearchParams();
          if (currentSearch)              params.set('search', currentSearch);
          if (currentPerson)              params.set('person', currentPerson);
          selectedFilters.status.forEach(v   => params.append('status[]', v));
          selectedFilters.priority.forEach(v => params.append('priority[]', v));
          selectedFilters.project.forEach(v  => params.append('project[]', v));
          window.open('print_tasks.php?' + params.toString(), '_blank');
        };

        // Quick Filters Logic
        $('#quickFilterBtn').click(function (e) {
          e.stopPropagation();
          tempFilters = JSON.parse(JSON.stringify(selectedFilters)); // Reset temp to current actual
          populateQuickFilters();
          $('#quickFiltersPanel').toggle();
        });

        $(document).click(function () { $('#quickFiltersPanel').hide(); });
        $('#quickFiltersPanel').click(function (e) { e.stopPropagation(); });

        let currentSort = { column: 'created_at', order: 'desc' };

        // Load visible columns from localStorage
        let savedCols = localStorage.getItem('tasksVisibleColumns');
        let defaultCols = ['title', 'updates', 'assignee', 'status', 'due_date', 'timeline', 'priority', 'description', 'project', 'created_at'];
        let visibleColumns = savedCols ? JSON.parse(savedCols) : defaultCols;

        // Auto-add new columns to saved state if missing
        if (savedCols) {
          if (!visibleColumns.includes('updates')) {
            visibleColumns.splice(1, 0, 'updates'); // Insert at index 1
            localStorage.setItem('tasksVisibleColumns', JSON.stringify(visibleColumns));
          }
        }

        const boardColumnMeta = [
          { key: 'title', label: 'Name', class: 'col-task' },
          { key: 'updates', label: 'Updates', class: 'col-updates' },
          { key: 'assignee', label: 'Person', class: 'col-owner' },
          { key: 'status', label: 'Status', class: 'col-status' },
          { key: 'due_date', label: 'Due Date', class: 'col-date' },
          { key: 'timeline', label: 'Timeline', class: 'col-timeline' },
          { key: 'priority', label: 'Priority', class: 'col-priority' },
          { key: 'description', label: 'Description', class: 'col-desc' },
          { key: 'project', label: 'Project', class: 'col-project' },
          { key: 'created_at', label: 'Date Created', class: 'col-created' }
        ];

        // Load group collapse states
        let collapsedGroups = JSON.parse(localStorage.getItem('tasksCollapsedGroups') || '{}');

        window.toggleGroupCollapse = function (groupId) {
          collapsedGroups[groupId] = !collapsedGroups[groupId];
          localStorage.setItem('tasksCollapsedGroups', JSON.stringify(collapsedGroups));
          applyGroupStates();
        };

        function applyGroupStates() {
          Object.keys(collapsedGroups).forEach(id => {
            const isCollapsed = collapsedGroups[id];
            const group = $(`#group-${id}`);
            group.find('.table-responsive').toggle(!isCollapsed);
            group.find('.group-arrow').css('transform', isCollapsed ? 'rotate(-90deg)' : 'rotate(0deg)');
          });
        }

        function populateSortOptions() {
          const select = $('#sortColumn');
          select.empty();
          boardColumnMeta.forEach(col => {
            select.append(`<option value="${col.key}">${col.label}</option>`);
          });
          select.val(currentSort.column);
        }

        function populateHideOptions() {
          const list = $('#columnToggleList');
          list.empty();
          boardColumnMeta.forEach(col => {
            const isChecked = visibleColumns.includes(col.key);
            list.append(`
            <div class="form-check" style="margin-bottom: 8px;">
              <input class="form-check-input col-toggle-check" type="checkbox" value="${col.key}" id="chk_${col.key}" ${isChecked ? 'checked' : ''}>
              <label class="form-check-label" for="chk_${col.key}" style="font-size: 13px; cursor: pointer;">
                ${col.label}
              </label>
            </div>
          `);
          });
        }

        populateSortOptions();
        populateHideOptions();

        // Hide Dropdown
        $('#hideBtn').click(function (e) {
          e.stopPropagation();
          $('#hideDropdown').toggle();
        });

        $(document).on('change', '.col-toggle-check', function () {
          const key = $(this).val();
          if (this.checked) {
            if (!visibleColumns.includes(key)) visibleColumns.push(key);
          } else {
            visibleColumns = visibleColumns.filter(c => c !== key);
          }
          localStorage.setItem('tasksVisibleColumns', JSON.stringify(visibleColumns));
          renderBoards();
        });

        $('#btnSelectAllCols').click(function () {
          visibleColumns = boardColumnMeta.map(c => c.key);
          localStorage.setItem('tasksVisibleColumns', JSON.stringify(visibleColumns));
          $('.col-toggle-check').prop('checked', true);
          renderBoards();
        });

        $(document).click(function () { $('#hideDropdown').hide(); });
        $('#hideDropdown').click(function (e) { e.stopPropagation(); });

        // Sort Dropdown
        $('#sortBtn').click(function (e) {
          e.stopPropagation();
          $('#sortDropdown').toggle();
        });

        $('#btnApplySort').click(function () {
          currentSort.column = $('#sortColumn').val();
          currentSort.order = $('#sortOrder').val();
          renderBoards();
          $('#sortDropdown').hide();
          Swal.fire({ title: 'Board Sorted', icon: 'success', timer: 1000, showConfirmButton: false });
        });

        $(document).click(function () { $('#sortDropdown').hide(); });
        $('#sortDropdown').click(function (e) { e.stopPropagation(); });

        function populateQuickFilters() {
          const filterConfigs = [
            { key: 'title', label: 'Name' },
            { key: 'status', label: 'Status' },
            { key: 'priority', label: 'Priority' },
            { key: 'project', label: 'Project' }
          ];

          const recentContainer = $('#qfRecentColumns');
          const allContainer = $('#qfAllColumns');
          recentContainer.empty(); allContainer.empty();

          filterConfigs.forEach(conf => {
            const uniqueValues = [...new Set(window.allTasksData.map(t => t[conf.key]))].filter(v => v).slice(0, 8);
            const colHtml = `
            <div class="qf-column">
              <div class="qf-column-name">${conf.label}</div>
              <div class="qf-items-list">
                ${uniqueValues.map(val => {
              const isActive = tempFilters[conf.key].includes(val);
              const count = window.allTasksData.filter(t => t[conf.key] === val).length;
              return `
                    <div class="qf-item ${isActive ? 'active' : ''}" data-type="${conf.key}" data-value="${val}">
                      <span>${val}</span>
                      <span class="qf-item-count">${count}</span>
                    </div>
                  `;
            }).join('')}
              </div>
            </div>
          `;
            recentContainer.append(colHtml);
            allContainer.append(colHtml);
          });
        }

        $('#quickFiltersPanel').on('click', '.qf-item', function () {
          const type = $(this).data('type'), val = $(this).data('value');
          const idx = tempFilters[type].indexOf(val);
          if (idx > -1) tempFilters[type].splice(idx, 1); else tempFilters[type].push(val);
          populateQuickFilters(); // Update highlights
        });

        $('#quickFiltersPanel').on('click', '#btnSaveQuickFilters', function () {
          selectedFilters = JSON.parse(JSON.stringify(tempFilters));
          renderBoards();
          Swal.fire({ title: 'Filters Applied', icon: 'success', timer: 1000, showConfirmButton: false });
          $('#quickFiltersPanel').hide();
        });

        $('#qfClearAll').click(function () {
          selectedFilters = { title: [], status: [], priority: [], project: [], person: '' };
          tempFilters = JSON.parse(JSON.stringify(selectedFilters));
          currentSearch = ''; currentPerson = '';
          $('#boardSearch').val('');
          $('.person-item').removeClass('active');
          $('[data-person=""]').addClass('active');
          renderBoards();
          populateQuickFilters();
        });

        // Quick Create Logic
        $('#btnAddTask').on('click', function(e) {
          e.preventDefault();
          $('.btn-new-task').first().trigger('click');
        });

        $(document).on('click', '.btn-new-task, .add-row', function (e) {
          e.preventDefault();
          console.log('Creation button clicked');
          const btn = $(this);
          if (btn.data('loading')) return;
          btn.data('loading', true).prop('disabled', true).css('opacity', '0.5');

          $.ajax({
            url: 'actions/tasks_actions.php',
            type: 'POST',
            dataType: 'json',
            data: { action: 'quick_create', title: 'New Item' },
            success: function (res) {
              console.log('Creation response received:', res);
              if (res.success && res.id) {
                currentSearch = ''; // Clear search to ensure new item shows
                loadTasks(() => {
                  console.log('Tasks reloaded, looking for ID:', res.id);
                  const newRow = $(`tr[data-id="${res.id}"]`);
                  if (newRow.length) {
                    const titleCell = newRow.find('.cell-editable[data-field="title"]');
                    titleCell.focus();
                    newRow[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                    newRow.addClass('selected-row');
                    setTimeout(() => newRow.removeClass('selected-row'), 2000);

                    const range = document.createRange();
                    const sel = window.getSelection();
                    range.selectNodeContents(titleCell[0]);
                    range.collapse(false);
                    sel.removeAllRanges();
                    sel.addRange(range);
                  } else {
                    console.warn('Row with ID ' + res.id + ' not found in DOM after reload');
                  }
                });
              } else {
                console.error('Creation failed:', res.message);
                Swal.fire('Error', res.message || 'Failed to create task', 'error');
              }
            },
            error: function (err) {
              console.error('AJAX Error:', err);
              Swal.fire('Error', 'Connection failed', 'error');
            },
            complete: function () {
              btn.data('loading', false).prop('disabled', false).css('opacity', '1');
            }
          });
        });

        let todoTable, completedTable;

        function loadTasks(callback) {
          if (todoTable) todoTable.ajax.reload(callback, false);
          if (completedTable) completedTable.ajax.reload(null, false);
          
          $.ajax({
            url: 'actions/tasks_datatable.php',
            type: 'POST',
            dataType: 'json',
            data: { draw: 1, start: 0, length: 1000 },
            success: function(res) {
              window.allTasksData = res.aaData || []; 
              if (typeof callback === 'function') callback();
            },
            error: function(xhr) {
              console.error('loadTasks error:', xhr.responseText);
            }
          });
        }

        function renderBoards() { loadTasks(); updateFilterIndicators(); }

        function initDataTables() {

        const dtConfig = (group) => ({
            processing: true,
            serverSide: true,
            ajax: {
              url: 'actions/tasks_datatable.php',
              type: 'POST',
              data: function (d) {
                d.group_filter = group;
                d.assignee_filter = currentPerson;
                d.project_filter = selectedFilters.project.join(',');
                d.status_filter = selectedFilters.status.join(',');
                d.priority_filter = selectedFilters.priority.join(',');
                d.search_filter = currentSearch;
              }
            },
            columns: [
              { data: null, className: 'col-marker', orderable: false, render: () => '<div class="row-marker"></div><i class="ti ti-grip-vertical grip-handle"></i>' },
              { data: 'id', className: 'col-select', orderable: false, render: (id) => `<input type="checkbox" class="task-checkbox" value="${id}">` },
              { data: 'title', className: 'col-task', render: (data, type, row) => `
                <div class="cell-editable" data-field="title" contenteditable="${userPermissions.can_edit}" style="width: 100%; height: 100%; outline: none;">
                  ${htmlDecode(data || '')}
                </div>
                <button class="btn-open-task" onclick="openTaskModal(${row.id})" contenteditable="false" style="cursor: pointer;">
                  <i class="ti ti-layout-sidebar-right"></i> Open
                </button>
              ` },
              { data: 'updates_count', className: 'col-updates', render: (count, type, row) => `
                <div style="cursor: pointer; position: relative;" onclick="openTaskModal(${row.id})">
                  <i class="ti ti-message-dots" style="font-size: 18px; color: ${count > 0 ? 'var(--monday-blue)' : '#ccc'};"></i>
                  ${count > 0 ? `<span style="position: absolute; top: -5px; right: -5px; background: var(--monday-blue); color: #fff; font-size: 9px; min-width: 14px; height: 14px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; border: 1px solid #fff;">${count}</span>` : ''}
                </div>
              ` },
              { data: 'assignee', className: 'col-owner', render: (data) => `
                <div class="owner-avatar" title="${data || 'Unassigned'}">${(data || '?').charAt(0).toUpperCase()}</div>
              ` },
              { data: 'status', className: 'col-status', render: (data) => `<div class="status-block ${getStatusClass(data)} btn-status-trigger" data-status="${data}">${data}</div>` },
              { data: 'due_date', className: 'col-date', render: (data) => `
                <div class="date-picker-trigger" data-date="${data || ''}">
                  ${data ? formatDate(data) : `<i class="ti ti-calendar-plus" style="font-size: 18px; color: #ccc;" data-tooltip="Add due date"></i>`}
                </div>
              ` },
              { data: 'timeline', className: 'col-timeline', render: (data) => `
                <div class="timeline-picker-trigger" data-range="${data || ''}">
                  <div class="timeline-bar">${formatTimeline(data)}</div>
                </div>
              ` },
              { data: 'priority', className: 'col-priority', render: (data) => `<div class="priority-block ${getPriorityClass(data)} btn-priority-trigger" data-priority="${data}">${data}</div>` },
              { data: 'description', className: 'col-desc', render: (data) => `
                <div class="cell-editable" data-field="description" contenteditable="${userPermissions.can_edit}" style="width: 100%; height: 100%; outline: none;">
                  ${htmlDecode(data || '')}
                </div>
              ` },
              { data: 'project', className: 'col-project', render: (data) => `
                <div class="btn-project-trigger" data-project="${htmlDecode(data || '')}">
                  ${data ? htmlDecode(data) : `<i class="ti ti-plus" style="color: #ccc; font-size: 18px;" data-tooltip="Add Project"></i>`}
                </div>
              ` },
              { data: 'created_at', className: 'col-created', render: (data) => data ? new Date(data).toLocaleDateString() : '-' }
            ],
            dom: 'tp',
            pageLength: 10,
            ordering: true,
            order: [[11, 'desc']],
            language: { emptyTable: "No tasks found in this group" },
            drawCallback: function (settings) {
              syncColumnVisibility();
              $('.date-picker-trigger').each(function () {
                const el = this, id = $(el).closest('tr').data('id'), current = $(el).data('date');
                flatpickr(el, {
                  defaultDate: current || null, dateFormat: "Y-m-d", disableMobile: "true", clickOpens: userPermissions.can_edit,
                  onChange: (dates, str) => { if(str) { $.post('actions/tasks_actions.php', { action: 'update_field', id: id, field: 'due_date', value: str }, () => { window.updateLocalTaskData(id, 'due_date', str); loadTasks(); }); } }
                });
              });
              $('.timeline-picker-trigger').each(function () {
                const el = this, id = $(el).closest('tr').data('id'), current = $(el).data('range');
                flatpickr(el, {
                  mode: "range", defaultDate: current ? current.split(" to ") : null, dateFormat: "Y-m-d", disableMobile: "true", clickOpens: userPermissions.can_edit,
                  onChange: (dates, str) => { if(dates.length === 2) { $.post('actions/tasks_actions.php', { action: 'update_field', id: id, field: 'timeline', value: str }, () => { window.updateLocalTaskData(id, 'timeline', str); loadTasks(); }); } }
                });
              });
            },
            createdRow: function(row, data) { 
              $(row).attr('data-id', data.id);
              $(row).data('id', data.id);
            }
          });

          todoTable = $('#todoTable').DataTable(dtConfig('todo'));
          completedTable = $('#completedTable').DataTable(dtConfig('completed'));
        }

        function syncColumnVisibility() {
          const tables = [todoTable, completedTable];
          const colMap = { 'title': 2, 'updates': 3, 'assignee': 4, 'status': 5, 'due_date': 6, 'timeline': 7, 'priority': 8, 'description': 9, 'project': 10, 'created_at': 11 };
          tables.forEach(t => { if(t) Object.keys(colMap).forEach(k => { 
            const isVisible = visibleColumns.includes(k);
            t.column(colMap[k]).visible(isVisible);
          }); });
        }

        // Event Delegation for triggers
        $(document).on('click', '.btn-status-trigger', function (e) {
          if (!userPermissions.can_edit) return;
          e.stopPropagation();
          const tr = $(this).closest('tr');
          const id = tr.attr('data-id');
          console.log('Status trigger clicked for Task ID:', id, 'Current Status:', $(this).data('status'));
          window.activeTaskIdForStatus = id;
          const rect = this.getBoundingClientRect();
          $('#statusPicker').css({ top: (rect.bottom + window.scrollY) + 'px', left: (rect.left + window.scrollX) + 'px' }).show();
        });

        $('#statusPicker').on('click', '.status-option-item', function (e) {
          e.preventDefault(); e.stopPropagation();
          const status = $(this).data('status'), id = window.activeTaskIdForStatus;
          console.log('Status option clicked:', status, 'for Task ID:', id);
          if (!id) { console.error('No Task ID found when clicking status option'); return; }
          $.ajax({
            url: "actions/tasks_actions.php",
            type: "POST",
            dataType: 'json',
            data: { action: 'update_field', id: id, field: 'status', value: status },
            success: function(res) {
              if (res.success) {
                window.updateLocalTaskData(id, 'status', status); 
                $('#statusPicker').hide(); 
                loadTasks();
              } else {
                Swal.fire('Error', res.message || 'Failed to update status', 'error');
              }
            },
            error: function(xhr) {
              console.log('Status update error:', xhr.responseText);
            }
          });
        });

        $(document).on('click', '.btn-priority-trigger', function (e) {
          if (!userPermissions.can_edit) return;
          e.stopPropagation();
          const tr = $(this).closest('tr');
          const id = tr.attr('data-id');
          console.log('Priority trigger clicked for Task ID:', id, 'Current Priority:', $(this).data('priority'));
          window.activeTaskIdForPriority = id;
          const rect = this.getBoundingClientRect();
          $('#priorityPicker').css({ top: (rect.bottom + window.scrollY) + 'px', left: (rect.left + window.scrollX) + 'px' }).show();
        });

        $('#priorityPicker').on('click', '.priority-option-item', function (e) {
          e.preventDefault(); e.stopPropagation();
          const priority = $(this).data('priority'), id = window.activeTaskIdForPriority;
          console.log('Priority option clicked:', priority, 'for Task ID:', id);
          if (!id) { console.error('No Task ID found when clicking priority option'); return; }
          $.ajax({
            url: "actions/tasks_actions.php",
            type: "POST",
            dataType: 'json',
            data: { action: 'update_field', id: id, field: 'priority', value: priority },
            success: function(res) {
              if (res.success) {
                window.updateLocalTaskData(id, 'priority', priority); 
                $('#priorityPicker').hide(); 
                loadTasks();
              } else {
                Swal.fire('Error', res.message || 'Failed to update priority', 'error');
              }
            },
            error: function(xhr) {
              console.log('Priority update error:', xhr.responseText);
            }
          });
        });

        $(document).on('click', '.btn-project-trigger', function (e) {
          if (!userPermissions.can_edit) return;
          e.stopPropagation();
          const tr = $(this).closest('tr');
          const id = tr.attr('data-id');
          console.log('Project trigger clicked for Task ID:', id, 'Current Project:', $(this).data('project'));
          window.activeTaskIdForProject = id;
          renderProjectList($(this).data('project'));
          const rect = this.getBoundingClientRect();
          $('#projectPicker').css({ top: (rect.bottom + window.scrollY) + 'px', left: (rect.left + window.scrollX) + 'px' }).show();
          setTimeout(() => $('#projectSearchInput').focus().val(''), 10);
        });

        function renderProjectList(selected = '') {
          const list = $('#projectPickerList'), search = $('#projectSearchInput').val().toLowerCase();
          list.empty();
          const filtered = (window.projectData || []).filter(p => p.name.toLowerCase().includes(search));
          if (filtered.length === 0) { list.append('<div style="padding:10px;text-align:center;color:#999;font-size:12px;">No projects found</div>'); return; }
          filtered.forEach(p => {
            list.append(`<div class="project-item ${p.name === selected ? 'active' : ''}" data-project="${p.name}" data-id="${p.id}">${p.name}</div>`);
          });
        }

        $('#projectPicker').on('click', '.project-item', function (e) {
          e.stopPropagation();
          const name = $(this).data('project'), pid = $(this).data('id'), id = window.activeTaskIdForProject;
          console.log('Project item clicked:', name, 'for Task ID:', id);
          if (!id) { console.error('No Task ID found when clicking project item'); return; }
          
          $.ajax({
            url: "actions/tasks_actions.php",
            type: "POST",
            dataType: 'json',
            data: {
              action: 'update_project',
              id: id,
              project_id: pid,
              project_name: name
            },
            success: function (response) {
              console.log('Project update response:', response);
              if (response.success) {
                window.updateLocalTaskData(id, 'project_name', name);
                window.updateLocalTaskData(id, 'project_id', pid);
                $('#projectPicker').hide();
                loadTasks();
              } else {
                Swal.fire('Error', response.message || 'Failed to update project', 'error');
              }
            },
            error: function (xhr) {
              console.log('Project update error:', xhr.responseText);
              Swal.fire('Error', 'Server error occurred during update', 'error');
            }
          });
        });

        $('#projectSearchInput').on('input', function () {
          renderProjectList();
        });

        // Group By Logic
        $('#groupByBtn').click(function (e) {
          e.stopPropagation();
          $('#groupByDropdown').toggle();
        });

        $('.group-by-option').click(function () {
          currentGroupBy = $(this).data('group');
          $('.group-by-option').css('background', 'none').css('color', '#333');
          $(this).css('background', 'var(--monday-blue)').css('color', '#fff');
          $('#groupByDropdown').hide();
          renderBoards();
        });

        $(document).click(function () { $('#groupByDropdown').hide(); });

        function updateBatchBar() {
          const checked = $('.task-checkbox:checked').not('.select-all');
          const count = checked.length;
          $('#selectedCount').text(count);
          if (count > 0) {
            $('#batchActionBar').addClass('active');
          } else {
            $('#batchActionBar').removeClass('active');
          }
        }

        $(document).on('change', '.task-checkbox', function () {
          if ($(this).hasClass('select-all')) {
            const table = $(this).closest('table');
            table.find('.task-checkbox').prop('checked', $(this).prop('checked'));
          }
          updateBatchBar();
        });

        $('#btnCloseBatchBar').click(function () {
          $('.task-checkbox').prop('checked', false);
          updateBatchBar();
        });

        $('.btn-batch-delete').click(function () {
          const ids = [];
          $('.task-checkbox:checked').not('.select-all').each(function () {
            ids.push($(this).closest('tr').data('id'));
          });

          if (ids.length === 0) return;

          Swal.fire({
            title: 'Delete ' + ids.length + ' items?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#df2f4a',
            cancelButtonColor: '#666',
            confirmButtonText: 'Yes, delete them!'
          }).then((result) => {
            if (result.isConfirmed) {
              $.post('actions/tasks_actions.php', { action: 'batch_delete', ids: ids }, function (res) {
                if (res.success) {
                  updateBatchBar();
                  loadTasks();
                  Swal.fire('Deleted!', 'The selected tasks have been deleted.', 'success');
                } else {
                  Swal.fire('Error', res.message || 'Failed to delete tasks', 'error');
                }
              }, 'json');
            }
          });
        });

        function updateFilterIndicators() {
          // Person Count & Avatar
          if (currentPerson) {
            const user = userData.find(u => u.full_name === currentPerson);
            const avatarHtml = user && user.profile_pic ?
              `<img src="../uploads/profile/${user.profile_pic}" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">` :
              currentPerson.charAt(0).toUpperCase();

            $('#personActiveAvatar').html(avatarHtml).show();
            $('#personDefaultIcon').hide();
            $('#personFilterLabel').text(currentPerson);
            $('#btnClearPerson').show();
            $('#personFilterBtn').addClass('person-filter-active');
          } else {
            $('#personActiveAvatar').hide();
            $('#personDefaultIcon').show();
            $('#personFilterLabel').text('Person');
            $('#btnClearPerson').hide();
            $('#personFilterBtn').removeClass('person-filter-active');
          }

          // Sort Count
          const isDefaultSort = currentSort.column === 'title' && currentSort.order === 'asc';
          $('#sortBtn').html(`<i class="ti ti-arrows-sort"></i> Sort ${!isDefaultSort ? '/ 1' : ''}`);

          // Hide Count
          const hiddenCount = boardColumnMeta.length - visibleColumns.length;
          $('#hideBtn').html(`<i class="ti ti-eye-off"></i> Hide ${hiddenCount > 0 ? '/ ' + hiddenCount : ''}`);

          // Quick Filters Count
          let qfCount = 0;
          Object.keys(selectedFilters).forEach(k => {
            if (Array.isArray(selectedFilters[k])) qfCount += selectedFilters[k].length;
            else if (selectedFilters[k]) qfCount++;
          });
          $('#quickFilterBtn').html(`<i class="ti ti-filter"></i> Filter ${qfCount ? '/ ' + qfCount : ''}`);
        }

        function getStatusClass(s) {
          if (s === 'Done') return 'status-done';
          if (s === 'Working on it') return 'status-working';
          if (s === 'Stuck') return 'status-stuck';
          if (s === 'Critical') return 'status-critical';
          return 'status-empty';
        }
        function getPriorityClass(p) {
          return p === 'High' ? 'priority-high' : (p === 'Medium' ? 'priority-medium' : 'priority-low');
        }
        function formatDate(d) { return d ? new Date(d).toLocaleDateString('en-US', { month: 'short', day: 'numeric' }) : '-'; }
        function formatTimeline(tStr) {
          if (!tStr) return '<i class="ti ti-plus"></i> Set Timeline';
          const parts = tStr.split(' to ');
          if (parts.length !== 2) return tStr;

          const d1 = new Date(parts[0]);
          const d2 = new Date(parts[1]);

          const m1 = d1.toLocaleDateString('en-US', { month: 'short' });
          const m2 = d2.toLocaleDateString('en-US', { month: 'short' });
          const day1 = d1.getDate();
          const day2 = d2.getDate();

          if (m1 === m2 && d1.getFullYear() === d2.getFullYear()) {
            return `${m1} ${day1} - ${day2}`;
          } else {
            return `${m1} ${day1} - ${m2} ${day2}`;
          }
        }

        // Global click away listeners
        $(document).on('blur', '.cell-editable', function () {
          const tr = $(this).closest('tr');
          const id = tr.attr('data-id');
          const field = $(this).data('field');
          const val = $(this).text().trim();
          console.log('Inline edit blur for Task ID:', id, 'Field:', field, 'Value:', val);
          if (!id || !field) { console.warn('Missing ID or Field for inline edit'); return; }
          
          $.ajax({
            url: "actions/tasks_actions.php",
            type: "POST",
            dataType: 'json',
            data: { action: 'update_field', id: id, field: field, value: val },
            success: function(res) {
              console.log('Inline edit response for Task ID', id, ':', res);
              if (res.success) {
                window.updateLocalTaskData(id, field, val);
              }
            },
            error: function(xhr) {
              console.error('Inline edit error for Task ID', id, ':', xhr.responseText);
            }
          });
        });

        $(document).click(function () { 
          $('#statusPicker, #priorityPicker, #projectPicker, #assigneePicker, #groupByDropdown').hide(); 
        });
        $('#statusPicker, #priorityPicker, #projectPicker, #assigneePicker, #groupByDropdown').click(function (e) { 
          e.stopPropagation(); 
        });

        $(document).on('change', '.select-all', function () {
          const chk = $(this).prop('checked');
          $(this).closest('table').find('.task-checkbox').prop('checked', chk).closest('tr').toggleClass('selected-row', chk);
        });

        $(document).on('change', '.task-checkbox', function () {
          $(this).closest('tr').toggleClass('selected-row', $(this).prop('checked'));
        });

        $('#boardSearch').on('input', function () {
          currentSearch = $(this).val();
          renderBoards();
        });

        $(document).on('click', '.col-owner', function (e) {
          e.stopPropagation();
          const id = $(this).closest('tr').data('id');
          if (!id) return;
          window.activeTaskIdForAssignee = id;

          const rect = this.getBoundingClientRect();
          $('#assigneePicker').css({
            top: (rect.bottom + window.scrollY) + 'px',
            left: (rect.left + window.scrollX) + 'px'
          }).show();

          console.log("Picker opened for Task ID:", window.activeTaskIdForAssignee);
          console.log("Available Users:", window.userData);

          $('#assigneeSearch').val('').focus();
          renderAssigneeList();
        });

        $(document).click(function () { $('#assigneePicker').hide(); });
        $('#assigneePicker').click(function (e) { e.stopPropagation(); });

        $('#assigneeSearch').on('input', renderAssigneeList);

        function renderAssigneeList() {
          const search = $('#assigneeSearch').val().toLowerCase();

          // Get current assignee for the active task
          const task = window.allTasksData.find(t => t.id == window.activeTaskIdForAssignee);
          const currentName = task ? (task.assignee || 'Unassigned') : 'Unassigned';

          const filtered = window.userData.filter(u => u.full_name.toLowerCase().includes(search));
          let html = '';

          filtered.forEach(u => {
            const initials = u.full_name.charAt(0).toUpperCase();
            const isSelected = u.full_name === currentName;

            html += `
                <div class="assignee-item ${isSelected ? 'selected-assignee' : ''}" data-name="${u.full_name}" style="display: flex; align-items: center; gap: 10px; padding: 8px 16px; cursor: pointer; transition: background 0.1s;">
                   <div style="width: 24px; height: 24px; border-radius: 50%; background: #0073ea; color: #fff; font-size: 10px; display: flex; align-items: center; justify-content: center; font-weight: 600;">
                      ${initials}
                   </div>
                   <span style="font-size: 13px; color: #323338; flex-grow: 1;">${u.full_name}</span>
                   ${isSelected ? '<i class="ti ti-check" style="color: #0073ea; font-size: 16px;"></i>' : ''}
                </div>
              `;
          });

          if (filtered.length === 0) {
            html = '<div style="padding: 12px; text-align: center; color: #999; font-size: 13px;">No people found</div>';
          }
          $('#assigneeList').html(html);

          // Re-bind clicks directly to ensure they work
          $('.assignee-item').off('click').on('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            const name = $(this).data('name');
            updateAssignee(name);
          });
        }

        $(document).on('click', '.assignee-item', function (e) {
          e.preventDefault();
          e.stopImmediatePropagation();
          const name = $(this).data('name');
          updateAssignee(name);
        });

        $(document).on('click', '.btn-clear-assignee', function () {
          console.log("Clearing assignee for task", window.activeTaskIdForAssignee);
          updateAssignee('Unassigned');
        });

        function updateAssignee(name) {
          if (!window.activeTaskIdForAssignee) {
            console.warn("No active task ID for assignment!");
            return;
          }
          $.ajax({
            url: 'actions/tasks_actions.php',
            type: 'POST',
            data: {
              action: 'update_field',
              id: window.activeTaskIdForAssignee,
              field: 'assignee_name',
              value: name
            },
            success: function (res) {
              console.log("Assignment response:", res);
              if (res.success) {
                window.updateLocalTaskData(window.activeTaskIdForAssignee, 'assignee_name', name);
                $('#assigneePicker').hide();
                loadTasks();
              } else {
                console.error("Server Error:", res.message);
              }
            },
            error: function (xhr, status, err) {
              console.error("Assignment AJAX failed:", status, err);
              alert("Connection failed while assigning user.");
            }
          });
        }

        $(document).on('contextmenu', '.monday-board tr', function (e) {
          e.preventDefault(); const id = $(this).data('id'); if (!id) return;
          Swal.fire({ title: 'Delete?', showCancelButton: true }).then(r => {
            if (r.isConfirmed) $.post('actions/tasks_actions.php', { action: 'delete', id: id }, () => loadTasks());
          });
        });

        // Task Modal Logic
        let selectedSchedule = null;

        $('#taskUpdateInput').on('focus', function () {
          $('#updateBtnGroup').css('display', 'flex');
        });

        $('#btnToggleSchedule').click(function (e) {
          e.stopPropagation();
          $('#scheduleDropdown').toggle();
        });

        $('.schedule-item').click(function (e) {
          e.stopPropagation();
          const type = $(this).data('time');
          const now = new Date();
          let target = new Date();

          const applySchedule = (targetDate) => {
            selectedSchedule = targetDate.toISOString().slice(0, 19).replace('T', ' ');
            $('#scheduleDropdown').hide();
            $('#btnToggleSchedule').css('color', 'var(--monday-blue)');

            const label = targetDate.toLocaleString([], { month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit' });
            $('#scheduleBadgeContainer').html(`
            <div style="display: inline-flex; align-items: center; gap: 8px; padding: 6px 12px; background: #e5f4ff; color: var(--monday-blue); border-radius: 100px; font-size: 12px; font-weight: 600; border: 1px solid rgba(0,115,235,0.2);">
              <i class="ti ti-calendar-event"></i> Scheduled: ${label}
              <i class="ti ti-x" id="btnClearSchedule" style="cursor: pointer; margin-left: 4px; opacity: 0.7;"></i>
            </div>
          `).show();
          };

          if (type === 'tomorrow') {
            target.setDate(now.getDate() + 1);
            target.setHours(9, 0, 0, 0);
            applySchedule(target);
          } else if (type === 'monday') {
            const daysToMonday = (8 - now.getDay()) % 7 || 7;
            target.setDate(now.getDate() + daysToMonday);
            target.setHours(9, 0, 0, 0);
            applySchedule(target);
          } else if (type === 'custom') {
            $('#scheduleDropdown').hide();
            Swal.fire({
              title: 'Select Custom Time',
              html: '<input id="swal-datetime" class="swal2-input" type="datetime-local" style="width: 80%;">',
              focusConfirm: false,
              showCancelButton: true,
              confirmButtonText: 'Set Schedule',
              target: document.getElementById('taskSideModal'),
              preConfirm: () => {
                const val = document.getElementById('swal-datetime').value;
                if (!val) {
                  Swal.showValidationMessage('Please select a date and time');
                  return false;
                }
                return new Date(val);
              }
            }).then((result) => {
              if (result.isConfirmed && result.value) {
                applySchedule(result.value);
              }
            });
          }
        });

        $(document).on('click', '#btnClearSchedule', function () {
          selectedSchedule = null;
          $('#scheduleBadgeContainer').hide().empty();
          $('#btnToggleSchedule').css('color', '');
        });

        $(document).click(function () { $('#scheduleDropdown').hide(); });

        $('#btnPostUpdate').click(function () {
          const id = $('#modalTaskTitle').data('id');
          const content = $('#taskUpdateInput').html().trim();
          if (!content) return;

          const now = new Date();
          const localTimestamp = now.getFullYear() + '-' +
            ('0' + (now.getMonth() + 1)).slice(-2) + '-' +
            ('0' + now.getDate()).slice(-2) + ' ' +
            ('0' + now.getHours()).slice(-2) + ':' +
            ('0' + now.getMinutes()).slice(-2) + ':' +
            ('0' + now.getSeconds()).slice(-2);

          $.post('actions/tasks_actions.php', {
            action: 'save_update',
            task_id: id,
            parent_id: null, // Top-level composer is always parent null now
            content: content,
            scheduled_at: selectedSchedule || localTimestamp
          }, function (res) {
            console.log("Save update response:", res);
            if (res.success) {
              $('#taskUpdateInput').html('');
              selectedSchedule = null;
              $('#scheduleBadgeContainer').hide().empty();
              $('#btnToggleSchedule').css('color', '');
              window.loadTaskUpdates(id);
            }
          });
        });

        $(document).on('click', '.btn-reply-trigger', function () {
          const id = $(this).data('id');
          $('.inline-reply-box').hide();
          $(`#inlineReplyContainer_${id}`).show().find('.inline-reply-input').focus();
        });

        $(document).on('click', '.btn-cancel-inline', function () {
          $(this).closest('.inline-reply-box').hide().find('.inline-reply-input').html('');
        });

        $(document).on('click', '.btn-post-inline', function () {
          const parentId = $(this).data('id');
          const taskId = $('#modalTaskTitle').data('id');
          const content = $(this).closest('.inline-reply-box').find('.inline-reply-input').html().trim();

          if (!content) return;

          const now = new Date();
          const localTimestamp = now.getFullYear() + '-' +
            ('0' + (now.getMonth() + 1)).slice(-2) + '-' +
            ('0' + now.getDate()).slice(-2) + ' ' +
            ('0' + now.getHours()).slice(-2) + ':' +
            ('0' + now.getMinutes()).slice(-2) + ':' +
            ('0' + now.getSeconds()).slice(-2);

          $.post('actions/tasks_actions.php', {
            action: 'save_update',
            task_id: taskId,
            parent_id: parentId,
            content: content,
            scheduled_at: localTimestamp
          }, function (res) {
            if (res.success) {
              window.loadTaskUpdates(taskId);
            }
          });
        });

        $('#modalTaskTitle').on('blur', function () {
          const id = $(this).data('id');
          const val = $(this).text().trim();
          if (!id) return;

          $.post('actions/tasks_actions.php', { action: 'update_field', id: id, field: 'title', value: val }, () => {
            window.updateLocalTaskData(id, 'title', val);
            loadTasks(); // Refresh board to sync change
          });
        });

        $('#btnCloseTaskModal, #taskModalOverlay').click(window.closeTaskModal);

        $('#boardSearch').off('input').on('input', function () {
          currentSearch = $(this).val();
          loadTasks();
        });

        initDataTables();
        loadTasks();
      });
    </script>
</body>

</html>