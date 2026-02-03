<?php
$wordCount = 0;
$inputText = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $inputText = isset($_POST['userText']) ? trim($_POST['userText']) : '';

    if (!empty($inputText)) {
        $wordCount = str_word_count($inputText);
    }
    $inputText = '';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Word Counter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #28221F;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 400px;
            position: relative;
        }
        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        textarea {
            width: 100%;
            height: 150px;
            padding: 10px;
            font-size: 14px;
            border-radius: 4px;
            border: 1px solid #ccc;
            resize: vertical;
        }
        button {
            margin-top: 15px;
            width: 100%;
            padding: 10px;
            background-color: #28221F;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #28221F;
        }
        .result {
            margin-top: 20px;
            font-size: 16px;
            color: #333;
            text-align: center;
            opacity: 1; 
            transition: opacity 0.5s ease;
        }
        .hidden {
            opacity: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Word Counter For Handsome Only</h2>
        <form method="POST" action="">
            <label for="userText">Type your text below:</label>
            <textarea id="userText" name="userText" placeholder="Start typing..."><?php echo htmlspecialchars($inputText); ?></textarea>
            <button type="submit">Count Words</button>
        </form>
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            <div id="resultMessage" class="result">
                <?php if ($wordCount > 1): ?>
                    You have typed <?php echo $wordCount; ?> words.
                <?php else: ?>
                    Please enter some text to count words.
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <script>
        <?php if ($_SERVER["REQUEST_METHOD"] == "POST"): ?>
            setTimeout(function() {
                var message = document.getElementById('resultMessage');
                if (message) {
                    message.classList.add('hidden');
                }
            }, 5000);
        <?php endif; ?>
    </script>
</body>
</html>