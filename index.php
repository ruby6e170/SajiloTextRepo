<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SajiloText2 | Smart Education AI</title>
    <meta name="description" content="SajiloText2 uses Gemini 1.5 Flash AI to simplify English and translate to Nepali for students.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>SajiloText AI</h1>
            <p>Transform complex text into student-friendly explanations.</p>
        </header>

        <main class="card">
            <form id="ai-form">
                <div class="input-group">
                    <label for="inputText">Enter text or upload an image of your notes</label>
                    <textarea 
                        id="inputText" 
                        name="inputText" 
                        placeholder="Paste your text here..." 
                    ></textarea>
                </div>

                <div class="input-group">
                    <label for="imageInput">Or upload an image (OCR)</label>
                    <input type="file" id="imageInput" name="imageInput" accept="image/*" class="file-input">
                    <div id="image-preview" class="image-preview"></div>
                </div>
                
                <div class="btn-container">
                    <button type="submit" id="submit-btn" class="flex-center">
                        <span class="loader" id="loader"></span>
                        <span id="btn-text">Simplify with AI</span>
                    </button>
                </div>
            </form>
        </main>

        <section id="result-container" class="container">
            <div class="result-card" id="result-output">
                <!-- AI Output will be injected here -->
            </div>
        </section>
    </div>

    <footer>
        <p>&copy; 2026 SajiloText AI. Powered by Gemini 1.5 Flash.</p>
    </footer>

    <script src="assets/js/main.js"></script>
</body>
</html>
