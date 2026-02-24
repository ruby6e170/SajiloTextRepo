document.addEventListener('DOMContentLoaded', () => {
    const aiForm = document.getElementById('ai-form');
    const submitBtn = document.getElementById('submit-btn');
    const loader = document.getElementById('loader');
    const btnText = document.getElementById('btn-text');
    const resultContainer = document.getElementById('result-container');
    const resultOutput = document.getElementById('result-output');
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('image-preview');

    // Image Preview logic
    imageInput.addEventListener('change', function () {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                imagePreview.style.display = 'block';
            }
            reader.readAsDataURL(file);
        } else {
            imagePreview.innerHTML = '';
            imagePreview.style.display = 'none';
        }
    });

    aiForm.addEventListener('submit', async (e) => {
        e.preventDefault();

        // UI Feedback
        submitBtn.disabled = true;
        loader.style.display = 'inline-block';
        btnText.textContent = 'Processing ...';
        resultContainer.style.display = 'none';

        const formData = new FormData(aiForm);

        try {
            const response = await fetch('process.php', {
                method: 'POST',
                body: formData
            });

            // Get raw text first to detect PHP errors
            const rawText = await response.text();

            let data;
            try {
                data = JSON.parse(rawText);
            } catch (pErr) {
                console.error("Invalid JSON:", rawText);
                throw new Error("Server Error: The response was not valid JSON. Check your XAMPP logs.");
            }

            if (data.success === false || data.error) {
                showError(data.error || "Unknown AI Error");
            } else {
                renderResult(data.output);
            }
        } catch (error) {
            showError(error.message);
            console.error('Submit Error:', error);
        } finally {
            submitBtn.disabled = false;
            loader.style.display = 'none';
            btnText.textContent = 'Simplify with AI';
        }
    });

    function renderResult(text) {
        // Simple formatting
        const sections = text.split(/(?=\d\.\s+SIMPLE|SIMPLE ENGLISH|SIMPLE NEPALI|PARALLEL FLOW)/i);

        let htmlContent = '';

        sections.forEach(section => {
            if (section.trim()) {
                const lines = section.trim().split('\n');
                let header = lines.shift().replace(/^#+\s*/, '').replace(/^\d\.\s*/, '');
                const content = lines.join('\n');

                htmlContent += `
                    <div class="result-section">
                        <h3 class="result-header">${header}</h3>
                        <div class="result-content">${formatMarkdown(content)}</div>
                    </div>
                `;
            }
        });

        if (htmlContent === '') {
            htmlContent = `<div class="result-content">${formatMarkdown(text)}</div>`;
        }

        resultOutput.innerHTML = htmlContent;
        resultContainer.style.display = 'block';
        resultContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function formatMarkdown(text) {
        return text
            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
            .replace(/^\*\s+(.*)$/gm, '• $1')
            .replace(/\n/g, '<br>');
    }

    function showError(message) {
        resultOutput.innerHTML = `
            <div class="result-section" style="border-color: #ef4444; background: rgba(239, 68, 68, 0.1);">
                <h3 class="result-header" style="color: #ef4444;">System Error</h3>
                <div class="result-content" style="color: #fca5a5;">${message}</div>
                <p style="font-size: 0.8rem; margin-top: 10px; color: #94a3b8;">
                    Tip: Make sure Apache is running in XAMPP and your API key is correct.
                </p>
            </div>
        `;
        resultContainer.style.display = 'block';
    }
});
