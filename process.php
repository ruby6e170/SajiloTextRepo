<?php
// Prevent any PHP errors from leaking into the JSON output
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Invalid request method');
    }

    $input_text = $_POST['inputText'] ?? '';
    $image_file = $_FILES['imageInput'] ?? null;

    // Check if we have anything to work with
    $has_text = !empty(trim($input_text));
    $has_image = ($image_file && $image_file['error'] === UPLOAD_ERR_OK);

    if (!$has_text && !$has_image) {
        throw new Exception('Please provide either text or an image.');
    }

    // Your working API Key
    $api_key = "AIzaSyAjIPEpHZ5fVNIDqPQs9Lcs9h0oyn64jHU";

    $parts = [];

    // Construct the prompt
    $prompt = "You are an expert education AI called SajiloText. Provide 3 sections: 
    1. SIMPLE ENGLISH: Basic vocabulary.
    2. SIMPLE NEPALI: Natural translation, keep technical terms in English.
    3. PARALLEL FLOW: Hindlish/Neplish style explanation.
    
    Content to process: " . ($has_text ? $input_text : "Extract text from image and simplify it.");

    $parts[] = ["text" => $prompt];

    // Handle Image OCR if present
    if ($has_image) {
        $img_data = file_get_contents($image_file['tmp_name']);
        if ($img_data === false) {
            throw new Exception('Failed to read uploaded image file.');
        }
        $img_mime = mime_content_type($image_file['tmp_name']);
        $parts[] = [
            "inlineData" => [
                "mimeType" => $img_mime,
                "data" => base64_encode($img_data)
            ]
        ];
    }

    $data = [
        "contents" => [
            [
                "role" => "user",
                "parts" => $parts
            ]
        ],
        "generationConfig" => [
            "temperature" => 0.4,
            "maxOutputTokens" => 2048,
        ]
    ];

    $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=" . $api_key;

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Crucial for XAMPP
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 60); // Allow more time for OCR

    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curl_err = curl_error($ch);
    curl_close($ch);

    if ($curl_err) {
        throw new Exception('CURL Network Error: ' . $curl_err);
    }

    $result = json_decode($response, true);

    if ($http_code !== 200) {
        $error_msg = $result['error']['message'] ?? 'API Error (Status ' . $http_code . ')';
        throw new Exception($error_msg);
    }

    if (!isset($result['candidates'][0]['content']['parts'][0]['text'])) {
        if (isset($result['promptFeedback']['blockReason'])) {
            throw new Exception('Safety Filter Blocked Content: ' . $result['promptFeedback']['blockReason']);
        }
        throw new Exception('AI response was empty. Please try different text.');
    }

    $output = $result['candidates'][0]['content']['parts'][0]['text'];

    echo json_encode([
        'success' => true,
        'output' => $output
    ]);

}
catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
