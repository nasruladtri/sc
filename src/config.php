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
