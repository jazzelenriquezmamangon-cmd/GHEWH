<?php
define('PI', pi());

$area_input = null;
$calculated_radius = null;
$display_as_decimal = true; 

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['area'])) {
    $area_input = floatval($_POST['area']);

    $calculated_radius = sqrt($area_input / PI);

    if (strpos($_POST['area'], '.') !== false) {
        $decimal_places = strlen(substr(strrchr($_POST['area'], '.'), 1));
        $rounded_radius = round($calculated_radius, $decimal_places);
    } else {
        $rounded_radius = round($calculated_radius);
    }

    if (isset($_POST['toggle'])) {
        if (isset($_POST['display_as_decimal']) && $_POST['display_as_decimal'] === 'true') {
            $display_as_decimal = false;
        } else {
            $display_as_decimal = true;
        }
    } else {
        $display_as_decimal = true;
    }
} else {
    $display_as_decimal = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Radius Calculator</title>
</head>
<body style="background-color: #3A4B41; font-family: Arial, sans-serif; margin: 0; padding: 0;">
<form method="post" style="text-align:center; margin-top:50px;">
    <h2 style="color:#E6CFA7;">Calculate Radius from Area</h2>
    <label for="area" style="font-size:1.2em; color:#E6CFA7;">Enter Area:</label>
    <input type="number" step="any" id="area" name="area" required
        value="<?php echo isset($_POST['area']) ? htmlspecialchars($_POST['area']) : ''; ?>"
        style="margin:10px; padding:8px; font-size:1em; border-radius:5px; border:1px solid #ccc;"/>
    <button type="submit" style="padding:10px 20px; font-size:1em; background-color:#E6CFA7; color:#3A4B41; border:none; border-radius:5px; cursor:pointer;">Calculate</button>
</form>

<?php if ($area_input !== null): ?>
<div style='font-family: Arial, sans-serif; max-width: 500px; margin: 30px auto; padding: 20px; border: 3px solid #E6CFA7; border-radius: 15px; background: linear-gradient(135deg, #3A4B41, #2E3A37); box-shadow: 0 8px 16px rgba(0,0,0,0.3);'>
<h2 style='text-align: center; color: #E6CFA7;'>Circle Result</h2>
<hr style='border: none; height: 2px; background-color: #E6CFA7; margin: 20px 0;'>
<p style='font-size: 1.2em; color: #E6CFA7;'><strong>Input Area:</strong> <?php echo htmlspecialchars($_POST['area']); ?></p>
<p style='font-size: 1.2em; color: #E6CFA7;'><strong>Calculated Radius:</strong> 
<?php
if ($display_as_decimal) {
    echo $calculated_radius;
} else {
    echo round($calculated_radius);
}
?>
</p>
<form method="post" style="display:inline;">
    <input type="hidden" name="area" value="<?php echo htmlspecialchars($_POST['area']); ?>">
    <input type="hidden" name="display_as_decimal" value="<?php echo $display_as_decimal ? 'true' : 'false'; ?>">
    <button type="submit" name="toggle" style="margin-top:10px; padding:8px 15px; font-size:1em; background-color:#E6CFA7; color:#3A4B41; border:none; border-radius:5px; cursor:pointer;">
        <?php echo $display_as_decimal ? 'Show as Whole Number' : 'Show as Decimal'; ?>
    </button>
</form>
<footer style='text-align: center; margin-top: 20px; font-style: italic; color: #E6CFA7;'>GOOD DOGGGG!🤤</footer>
</div>
<?php endif; ?>
</body>
</html>