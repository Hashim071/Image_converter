<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Converter</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to bottom right, #1e3a8a, #1e40af, #1e3a8a);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: rgba(29, 78, 216, 0.8);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 500px;
            text-align: center;
            color: white;
        }

        .drop-zone {
            border: 2px dashed #93c5fd;
            border-radius: 16px;
            background-color: rgba(59, 130, 246, 0.5);
            padding: 40px;
            cursor: pointer;
            margin-bottom: 20px;
        }

        input[type="file"] {
            position: absolute;
            left: -9999px;
        }

        .choose-btn {
            display: inline-block;
            background-color: #60a5fa;
            color: white;
            padding: 10px 24px;
            border-radius: 9999px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            text-align: center;
        }

        .choose-btn:hover {
            background-color: #3b82f6;
        }

        select {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: none;
            margin-top: 15px;
        }

        button {
            background-color: #facc15;
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 9999px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            width: 100%;
            margin-top: 20px;
        }

        button:hover {
            background-color: #eab308;
        }

        .success-section {
            margin-top: 24px;
        }

        .file-preview {
            margin-top: 16px;
            padding: 10px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.1);
        }

        .download-btn {
            display: inline-block;
            background-color: #22c55e;
            color: white;
            padding: 10px 24px;
            border-radius: 9999px;
            text-decoration: none;
            margin-top: 16px;
        }

        .download-btn:hover {
            background-color: #16a34a;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="drop-zone" ondragover="event.preventDefault()" ondrop="handleDrop(event)">
            <h2>Upload & Convert Document</h2>

            <form id="uploadForm" action="{{ route('doc.convert') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <!-- Hidden File Input -->
                <input type="file" id="docInput" name="document" required onchange="previewFile(event)">

                <!-- Styled Label as Button -->
                <label for="docInput" class="choose-btn">Choose File</label>

                <!-- Conversion Type -->
                <div style="margin-top:15px; text-align:left;">
                    <label for="conversion_type" style="font-size:14px;">Select Conversion Type:</label>
                    <select name="conversion_type" id="conversion_type" required>
                        <option value="">-- Choose an option --</option>
                        <option value="pdf_to_word">PDF → Word</option>
                        <option value="word_to_pdf">Word → PDF</option>
                    </select>
                </div>

                <!-- Preview Section -->
                <div id="previewContainer" style="display:none;" class="file-preview">
                    <p><strong>Selected File:</strong> <span id="previewFileName"></span></p>
                </div>

                <!-- Submit Button -->
                <button type="submit">Convert Now</button>
            </form>

            <!-- Success Message -->
            @if (session('download'))
                <div class="success-section">
                    <p style="color:#bbf7d0;">✅ {{ session('success') }}</p>
                    <a href="{{ session('download') }}" download class="download-btn">Download File</a>
                </div>
            @endif

            <!-- Error Message -->
            @if (session('error'))
                <div class="success-section" style="color: #f87171;">
                    ❌ {{ session('error') }}
                </div>
            @endif
        </div>
    </div>

    <script>
        // Drag & Drop
        function handleDrop(event) {
            event.preventDefault();
            const fileInput = document.getElementById('docInput');
            fileInput.files = event.dataTransfer.files;
            previewFile({
                target: fileInput
            });
        }

        // Preview File Name
        function previewFile(event) {
            const file = event.target.files[0];
            const container = document.getElementById('previewContainer');
            const fileName = document.getElementById('previewFileName');

            if (!file) return;

            fileName.textContent = file.name;
            container.style.display = 'block';
        }
    </script>
</body>

</html>
