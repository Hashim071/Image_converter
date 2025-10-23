<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Image Converter</title>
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
        }

        .upload-icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 20px;
            color: #bfdbfe;
        }

        input[type="file"] {
            display: none;
        }

        button {
            background-color: #60a5fa;
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 9999px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #3b82f6;
        }

        select,
        input[type="number"] {
            padding: 10px;
            border-radius: 8px;
            border: none;
            width: 100%;
            margin-top: 8px;
        }

        .form-group {
            text-align: left;
            margin-top: 20px;
        }

        .form-group label {
            font-weight: 500;
            margin-bottom: 4px;
            display: block;
        }

        .success-section {
            margin-top: 24px;
        }

        .preview-img {
            margin-top: 16px;
            max-height: 160px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }

        .download-btn {
            display: inline-block;
            background-color: #facc15;
            color: white;
            padding: 10px 24px;
            border-radius: 9999px;
            text-decoration: none;
            margin-top: 16px;
        }

        .download-btn:hover {
            background-color: #eab308;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="drop-zone" ondragover="event.preventDefault()" ondrop="handleDrop(event)">
            <!-- Upload Icon -->
            {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                class="upload-icon"> --}}
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M4 12l8-8m0 0l8 8m-8-8v16" />
            </svg>

            <h2>Upload a File to Convert</h2>

            <form id="uploadForm" action="{{ route('converter.convert') }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                <input type="file" id="imageInput" name="image" required onchange="previewFile(event)">
                <button type="button" onclick="document.getElementById('imageInput').click()">Choose File</button>

                <div id="previewContainer" style="display:none;">
                    <img id="previewImage" src="" alt="Preview" class="preview-img">
                </div>

                <div class="form-group">
                    <label for="format">Convert To:</label>
                    <select name="format" id="format">
                        <option value="jpeg">JPEG</option>
                        <option value="png">PNG</option>
                        <option value="webp">WebP</option>
                        <option value="gif">GIF</option>
                        <option value="bmp">BMP</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="quality">Quality (% for JPEG/WebP)</label>
                    <input type="number" name="quality" id="quality" value="90" min="10" max="100">
                </div>

                <div class="form-group">
                    <label for="target_size">Target Size (KB)</label>
                    <input type="number" name="target_size" id="target_size" placeholder="e.g. 500">
                    <small style="color: #cbd5e1;">Leave empty to keep original size</small>
                </div>

                <button type="submit" style="margin-top: 20px; width: 100%;">Convert Now</button>
            </form>

            @if (session('download'))
                <div class="success-section">
                    <p class="text-green-300">✅ {{ session('success') }}</p>
                    <img src="{{ session('download') }}" alt="Converted Image" class="preview-img">
                    <a href="{{ session('download') }}" download class="download-btn">Download File</a>
                </div>
            @endif
        </div>
    </div>

    <script>
        function handleDrop(event) {
            event.preventDefault();
            const fileInput = document.getElementById('imageInput');
            fileInput.files = event.dataTransfer.files;
            previewFile({
                target: fileInput
            });
        }

        function previewFile(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('previewImage');
            const container = document.getElementById('previewContainer');

            if (!file) return;

            const fileType = file.type;

            if (fileType.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    container.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                container.style.display = 'none';
                preview.src = '';
            }
        }
    </script>
</body>

</html>
