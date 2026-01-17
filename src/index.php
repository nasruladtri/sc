<?php
/**
 * Sistem Cerdas Analisis Sentimen Komentar (Gen Z Edition)
 * Algoritma: AI Canggih (No Debat)
 * Tech Stack: PHP 8.0 Native, Tanpa Database Ribet
 */


// Database udah dibuang jauh-jauh ya guys
// require_once 'koneksi.php';
require_once 'config.php';
require_once 'ai_service.php';

// Siapin variabel dulu gan
$input_text = '';
$result = null;



// Kalo tombol dipencet, gas ken!
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['komentar'])) {
    $input_text = trim($_POST['komentar']);
    
    if (!empty($input_text)) {
        // Panggil AI buat ngehukum sentimennya
        $result = classifyWithAI($input_text);
        
        if ($result === false) {
            // Kalo AI lagi ngambek, kasih tau user
            $result = [
                'error' => true,
                'message' => 'Maaf, terjadi kesalahan saat menganalisis sentimen. Silakan coba lagi.'
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Analisis Sentimen - AI</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="ai-styles.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <h1>🤖 Sistem Analisis Sentimen AI</h1>
            <p class="subtitle">Powered by Advanced AI - Advanced Natural Language Understanding</p>
        </header>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Input Form -->
            <div class="card">
                <h2>💬 Masukkan Komentar Anda</h2>
                <p class="ai-info">🤖 <strong>Powered by AI</strong> - Sistem analisis sentimen cerdas menggunakan Large Language Model</p>
                <form method="POST" action="">
                    <textarea 
                        name="komentar" 
                        id="komentar" 
                        rows="4" 
                        placeholder="Contoh: Produk sangat bagus, pelayanan memuaskan!"
                        required
                    ><?php echo htmlspecialchars($input_text); ?></textarea>
                    
                    <button type="submit" class="btn-submit">
                        🔍 Analisis Sentimen dengan AI
                    </button>
                </form>
            </div>

            <!-- Result Display -->
            <?php if ($result !== null): ?>
                <?php if (isset($result['error'])): ?>
                <!-- Error Message -->
                <div class="card error-card">
                    <h2>⚠️ Terjadi Kesalahan</h2>
                    <p class="error-message"><?php echo htmlspecialchars($result['message']); ?></p>
                    <p class="error-hint">💡 <strong>Tip:</strong> Periksa koneksi internet Anda dan coba lagi.</p>
                </div>
                <?php else: ?>
                <!-- Success Result -->
                <div class="card result-card">
                    <h2>📊 Hasil Analisis</h2>
                    
                    <!-- AI Source Badge -->
                    <div class="ai-badge-container">
                        <span class="ai-badge">🤖 Analyzed by AI</span>
                    </div>
                    
                    <div class="result-label <?php echo strtolower($result['label']); ?>">
                        <span class="label-icon">
                            <?php 
                                if ($result['label'] === 'Positif') echo '😊';
                                elseif ($result['label'] === 'Negatif') echo '😞';
                                else echo '😐';
                            ?>
                        </span>
                        <span class="label-text">Sentimen: <?php echo $result['label']; ?></span>
                    </div>

                    <!-- Translation Info -->
                    <?php if (isset($result['translation']) && $result['translation']): ?>
                    <div class="translation-section" style="margin-top: 15px; padding: 10px; background: #e3f2fd; border-radius: 8px; border-left: 4px solid #2196f3;">
                        <h4 style="margin: 0 0 5px 0; color: #1565c0; font-size: 0.9em;">🌍 Terjemahan (dari <?php echo htmlspecialchars($result['original_language']); ?>):</h4>
                        <p style="margin: 0; font-style: italic; color: #333;">"<?php echo htmlspecialchars($result['translation']); ?>"</p>
                    </div>
                    <?php endif; ?>

                    <!-- Confidence Score -->
                    <?php if (isset($result['confidence'])): ?>
                    <div class="confidence-section">
                        <h4>🎯 Confidence Score:</h4>
                        <div class="confidence-bar-container">
                            <div class="confidence-bar" style="width: <?php echo $result['confidence']; ?>%">
                                <span class="confidence-value"><?php echo number_format($result['confidence'], 1); ?>%</span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- AI Reasoning -->
                    <?php if (isset($result['reasoning']) && !empty($result['reasoning'])): ?>
                    <div class="reasoning-section">
                        <h4>💡 Penjelasan AI:</h4>
                        <p class="reasoning-text"><?php echo htmlspecialchars($result['reasoning']); ?></p>
                    </div>
                    <?php endif; ?>

                    <!-- Probability Breakdown -->
                    <?php if (isset($result['probabilities'])): ?>
                    <div class="probability-section">
                        <h3>Distribusi Probabilitas:</h3>
                        <div class="probability-bars">
                            <?php foreach ($result['probabilities'] as $label => $prob): ?>
                            <div class="prob-item">
                                <div class="prob-label">
                                    <span><?php echo $label; ?></span>
                                    <span class="prob-value"><?php echo number_format($prob, 2); ?>%</span>
                                </div>
                                <div class="prob-bar-container">
                                    <div class="prob-bar <?php echo strtolower($label); ?>" 
                                         style="width: <?php echo $prob; ?>%">
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endif; ?>


                </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Algorithm Info -->
            <div class="card info-card">
                <h3>ℹ️ Tentang Teknologi</h3>
                <p><strong>Teknologi AI</strong> adalah Large Language Model (LLM) canggih yang menggunakan deep learning untuk memahami dan menganalisis sentimen teks dalam bahasa natural, termasuk bahasa Indonesia.</p>
                
                <div class="formula">
                    <h4>Keunggulan AI:</h4>
                    <ul style="margin: 10px 0; padding-left: 20px; color: #555;">
                        <li>🎯 <strong>Akurasi Tinggi:</strong> Memahami konteks dan nuansa bahasa</li>
                        <li>🧠 <strong>Contextual Understanding:</strong> Mengenali sarkasme dan negasi</li>
                        <li>⚡ <strong>No Training Required:</strong> Siap pakai tanpa data training</li>
                        <li>💡 <strong>Explainable AI:</strong> Memberikan penjelasan hasil klasifikasi</li>
                    </ul>
                </div>

                <div class="tech-stack">
                    <h4>Tech Stack:</h4>
                    <div class="badges">
                        <span class="badge">AI Model</span>
                        <span class="badge">PHP 8.0</span>
                        <span class="badge">MySQL 5.7</span>
                        <span class="badge">Docker</span>
                        <span class="badge">Apache</span>
                    </div>
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; 2026 Sistem Cerdas - AI-Powered Sentiment Analysis</p>
        </footer>
    </div>
</body>
</html>
