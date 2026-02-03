<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>For Grade Average</title>
    <style>
        form { max-width: 400px; margin: 50px auto; }
        input, button { width: 100%; padding: 10px; margin-bottom: 15px; box-sizing: border-box; }
        button { background: #05221a; color: white; border: none; cursor: pointer; font-size: 16px; }
    </style>
</head>
<body>
    <form method="POST">
        <label>Subject 1:</label>
        <input type="number" name="Sub1" step="0.1" min="0" max="100" required>
        
        <label>Subject 2:</label>
        <input type="number" name="Sub2" step="0.1" min="0" max="100" required>
        
        <label>Subject 3:</label>
        <input type="number" name="Sub3" step="0.1" min="0" max="100" required>
        
        <label>Subject 4:</label>
        <input type="number" name="Sub4" step="0.1" min="0" max="100" required>
        
        <label>Subject 5:</label>
        <input type="number" name="Sub5" step="0.1" min="0" max="100" required>
        
        <button type="submit" name="Average">Compute Average</button>
    </form>

    <?php
    if (isset($_POST['Average'])) {
        $Sub1 = (float)$_POST['Sub1'];
        $Sub2 = (float)$_POST['Sub2'];
        $Sub3 = (float)$_POST['Sub3'];
        $Sub4 = (float)$_POST['Sub4'];
        $Sub5 = (float)$_POST['Sub5'];
        
        $Average = ($Sub1 + $Sub2 + $Sub3 + $Sub4 + $Sub5) / 5;
        echo "<div style='max-width: 300px; margin: 20px auto; text-align: center;'>";
        echo "<h2 style='color: #05221a;'>Average Grade: " . number_format($Average, 2) . "%</h2>";
        echo "</div>";
    }
    ?>
</body>
</html>
