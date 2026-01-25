<?php
/**
 * Config File buat AI Integration bro
 * Tempat nyimpen API keys sama settingan rahasia
 */

// Settingan API AI nih boss
define('AI_API_KEY', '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');
define('AI_MODEL', 'google/gemini-2.0-flash-001'); // OpenRouter Model ID
define('AI_API_URL', 'https://openrouter.ai/api/v1/chat/completions');

// Settingan API Biar Gak Lemot
define('AI_TIMEOUT', 10); // seconds
define('AI_MAX_TOKENS', 256);
define('AI_TEMPERATURE', 0.1); // Lower = more consistent, Higher = more creative

// Settingan Aplikasi Kece
define('DEFAULT_MODE', 'ai'); // 'ai' or 'naive-bayes'
define('ENABLE_FALLBACK', true); // Auto-gas ke Naive Bayes kalo AI lagi ngambek

?>
