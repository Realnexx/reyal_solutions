<?php
/**
 * OpenRouter AI Configuration
 * Sign up at https://openrouter.ai to get a free API key.
 * No billing required for free-tier models.
 */

// Paste your OpenRouter API key here
define('OPENROUTER_API_KEY', '');

// Free model: OpenAI GPT-OSS 120B (free)
define('OPENROUTER_MODEL', 'openai/gpt-oss-120b:free');

// Optional site metadata sent to OpenRouter (for rankings / rate-limit context)
define('OPENROUTER_SITE_URL', 'http://localhost/reyal_solutions');
define('OPENROUTER_SITE_NAME', 'Reyal Solutions Admin');
