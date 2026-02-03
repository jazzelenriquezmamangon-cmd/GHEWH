<?php
$message = '';
$messageStyle = '';
$showMessage = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    // Form was submitted
    $email = $_POST['email'];
    $password = $_POST['password'];

    $emailValid = false;
    if (str_contains($email, '@') && str_contains($email, '.')) {
        $emailValid = true;
    }

    $passwordValid = false;
    if (strlen($password) >= 8 && 
        (str_contains($password, 'A') || str_contains($password, 'B') || 
        str_contains($password, 'a') || str_contains($password, 'b') ||
        str_contains($password, '0') || str_contains($password, '1'))) {
        $passwordValid = true;
    }

    // Set showMessage to true only if the form was submitted
    $showMessage = true;

    if ($emailValid && $passwordValid) {
        $message = "Login successful!";
        $messageStyle = "background-color: white; color: black; padding: 10px; border-radius: 5px; margin-bottom: 20px;";
    } else {
        $message = "Invalid email or password.";
        $messageStyle = "background-color: white; color: black; padding: 10px; border-radius: 5px; margin-bottom: 20px;";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>
    <style>
        body {
            background-color: #0E0C0B;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
            font-family: Arial, sans-serif;
        }

        .message {
            width: 100%;
            max-width: 340px;
            text-align: center;
        }

        .login-box {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            width: 300px;
        }

        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #413834;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #735f54;
        }
    </style>
</head>
<body>
    <?php if ($showMessage && $message): ?>
        <div class="message" id="statusMessage" style="<?php echo $messageStyle; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="login-box">
        <h2>Login</h2>
        <form method="post" action="">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" name="login" value="Login">
        </form>
    </div>

    <script>
        var messageDiv = document.getElementById('statusMessage');
        if (messageDiv) {
            setTimeout(function() {
                messageDiv.style.display = 'none';
            }, 3000);
        }
    </script>
</body>
</html>