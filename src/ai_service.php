<?php
/**
 * Modul Integrasi AI kekinian
 * Buat nge-call API AI biar bisa analisis sentimen gitu loh
 */

require_once 'config.php';

/**
 * Cek sentimen pake AI dong
 * 
 * @param string $text Curhatan user yang mau dicek
 * @return array|false Hasil kepo-kepoan AI atau false kalo error
 */
function classifyWithAI($text) {
    if (empty($text)) {
        return false;
    }
    
    // Bikin prompt biar AI-nya paham konteks
    $prompt = buildSentimentPrompt($text);
    
    // Gas panggil API AI-nya
    $response = callAIAPI($prompt);
    
    if ($response === false) {
        return false;
    }
    
    // Parse and validate response
    return parseSentimentResponse($response);
}

/**
    // Bedah jawaban dari AI nih
 * Ngeracik prompt biar AI-nya gak bingung
 * 
 * @param string $text Komen netizen
 * @return string Prompt yang udah jadi aesthetic
 */
function buildSentimentPrompt($text) {
    $prompt = <<<PROMPT
Kamu adalah sistem analisis sentimen cerdas yang bisa multi-bahasa.

Tugas kamu:
1. Deteksi bahasa asli dari komentar.
2. JIKA komentar bukan bahasa Indonesia, terjemahkan ke bahasa Indonesia yang baku namun kasual.
3. Analisis sentimen dari komentar (atau terjemahannya) dan klasifikasikan.

Klasifikasi Sentimen:
- Positif (sentimen positif, puas, senang, bagus)
- Negatif (sentimen negatif, kecewa, buruk, tidak puas)
- Netral (sentimen netral, biasa saja, standar)

Komentar User: "$text"

Berikan respons HANYA dalam format JSON dengan struktur ini (tanpa markdown atau backticks):
{
  "original_language": "Nama Bahasa (contoh: English, Javanese, Japanese)",
  "translation": "Terjemahan bahasa Indonesia (null jika sudah bahasa Indonesia)",
  "sentiment": "Positif|Negatif|Netral",
  "confidence": 0.95,
  "reasoning": "penjelasan singkat analisisnya"
}

Pastikan nilai sentiment HARUS tepat salah satu dari: Positif, Negatif, atau Netral.
PROMPT;
    
    return $prompt;
}

/**
 * Call AI API with cURL (Cara Lama tapi Manjur)
 * 
 * @param string $prompt Prompt yang mau dikirim
 * @return string|false Hasil jawaban AI atau false kalo zonk
 */
function callAIAPI($prompt) {
    $url = AI_API_URL;
    
    // Siapin payload (Format ala OpenAI gitu deh)
    $payload = [
        'model' => AI_MODEL,
        'messages' => [
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'temperature' => AI_TEMPERATURE,
        'max_tokens' => AI_MAX_TOKENS, // Ensure this constant matches OpenAI param name if needed (usually max_tokens)
    ];
    
    // Initialize cURL
    $ch = curl_init($url);
    
    // Set cURL options
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . AI_API_KEY,
            'HTTP-Referer: http://localhost:8080', // Required by OpenRouter
            'X-Title: Sistem Cerdas Sentimen',      // Optional but recommended
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => AI_TIMEOUT,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    
    // Execute request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_error = curl_error($ch);
    
    curl_close($ch);
    
    // Cek error cURL, siapa tau koneksi bapuk
    if ($response === false) {
        error_log("OpenRouter API cURL Error: " . $curl_error);
        return false;
    }
    
    // Check HTTP status
    if ($http_code !== 200) {
        error_log("OpenRouter API HTTP Error: " . $http_code . " - Response: " . $response);
        return false;
    }
    
    // Decode JSON response
    $data = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("OpenRouter API JSON Parse Error: " . json_last_error_msg());
        return false;
    }
    
    // Ambil isi pesannya doang (Format OpenAI)
    if (isset($data['choices'][0]['message']['content'])) {
        return $data['choices'][0]['message']['content'];
    }
    
    error_log("OpenRouter API Invalid Response Structure: " . substr($response, 0, 200));
    return false;
}

/**
 * Bedah respon sentimen dari AI
 * 
 * @param string $response Jawaban mentah dari API
 * @return array|false Data sentimen yang udah rapi atau false kalo error
 */
function parseSentimentResponse($response) {
    // Clean response - remove markdown code blocks if present
    $response = trim($response);
    $response = preg_replace('/^```json\s*/', '', $response);
    $response = preg_replace('/\s*```$/', '', $response);
    $response = trim($response);
    
    // Parse JSON
    $data = json_decode($response, true);
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        error_log("Failed to parse AI response JSON: " . json_last_error_msg());
        return false;
    }
    
    // Cek kelengkapan data, jangan ada yang ghosting
    if (!isset($data['sentiment']) || !isset($data['confidence'])) {
        error_log("AI response missing required fields");
        return false;
    }
    
    // Pastikan sentimennya valid, bukan yang aneh-aneh
    $valid_sentiments = ['Positif', 'Negatif', 'Netral'];
    if (!in_array($data['sentiment'], $valid_sentiments)) {
        error_log("Invalid sentiment value from AI: " . $data['sentiment']);
        return false;
    }
    
    // Normalize confidence to percentage
    $confidence = (float) $data['confidence'];
    if ($confidence <= 1) {
        $confidence = $confidence * 100; // Convert 0-1 to 0-100
    }
    
    return [
        'label' => $data['sentiment'],
        'confidence' => $confidence,
        'reasoning' => $data['reasoning'] ?? '',
        'original_language' => $data['original_language'] ?? 'Indonesia',
        'translation' => $data['translation'] ?? null,
        'source' => 'AI',
        'probabilities' => [
            'Positif' => $data['sentiment'] === 'Positif' ? $confidence : (100 - $confidence) / 2,
            'Negatif' => $data['sentiment'] === 'Negatif' ? $confidence : (100 - $confidence) / 2,
            'Netral' => $data['sentiment'] === 'Netral' ? $confidence : (100 - $confidence) / 2,
        ]
    ];
}

/**
 * Tes koneksi ke AI, nyambung gak nih?
 * 
 * @return bool True kalo aman jaya
 */
function testAIAPI() {
    $test_text = "Produk bagus";
    $result = classifyWithAI($test_text);
    return $result !== false;
}

?>





