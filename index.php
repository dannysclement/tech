<?php
// Handle upload if it's a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $uploadDir = __DIR__ . "/uploads/";
    if (!file_exists($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $fileName = basename($_FILES["image"]["name"]);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
        echo json_encode([
            "success" => true,
            "filename" => $fileName,
            "url" => "uploads/" . $fileName
        ]);
    } else {
        http_response_code(500);
        echo json_encode(["success" => false, "message" => "Upload failed"]);
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Image Upload</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      margin: 0;
      background-color: #f0f0f0;
    }
    .container {
      text-align: center;
      background: white;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    input[type="file"] {
      margin: 10px 0;
    }
    button {
      background-color: #4CAF50;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background-color: #45a049;
    }
    #preview {
      margin-top: 20px;
      max-width: 300px;
      max-height: 300px;
      display: none;
    }
    #message {
      margin-top: 10px;
      color: #333;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Upload an Image</h2>
    <input type="file" id="imageInput" accept="image/*">
    <button onclick="uploadImage()">Upload</button>
    <img id="preview" src="" alt="Image Preview">
    <p id="message"></p>
  </div>

  <script>
    function previewImage(event) {
      const imageInput = event.target;
      const preview = document.getElementById('preview');
      const message = document.getElementById('message');

      if (imageInput.files && imageInput.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
          preview.src = e.target.result;
          preview.style.display = 'block';
        };
        reader.readAsDataURL(imageInput.files[0]);
        message.textContent = '';
      } else {
        preview.style.display = 'none';
        message.textContent = 'Please select an image.';
      }
    }

    async function uploadImage() {
      const imageInput = document.getElementById('imageInput');
      const message = document.getElementById('message');

      if (!imageInput.files || !imageInput.files[0]) {
        message.textContent = 'Please select an image to upload.';
        return;
      }

      const formData = new FormData();
      formData.append('image', imageInput.files[0]);

      try {
        const response = await fetch('', { // same file handles PHP
          method: 'POST',
          body: formData
        });

        if (response.ok) {
          const result = await response.json();
          message.innerHTML = '✅ Image uploaded successfully!<br>' +
                              '📂 <a href="' + result.url + '" target="_blank">' + result.filename + '</a>';
          message.style.color = 'green';
        } else {
          throw new Error('Upload failed');
        }
      } catch (error) {
        message.textContent = 'Error uploading image: ' + error.message;
        message.style.color = 'red';
      }
    }

    document.getElementById('imageInput').addEventListener('change', previewImage);
  </script>
</body>
</html>
