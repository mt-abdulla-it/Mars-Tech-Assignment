<?php
$bmi = null;
$category = "";
$weight = "";
$height = "";
$wUnit = "kg";
$hUnit = "cm";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $weight = (float)($_POST["weight"] ?? 0);
    $height = (float)($_POST["height"] ?? 0);
    $wUnit = $_POST["w_unit"] ?? "kg";
    $hUnit = $_POST["h_unit"] ?? "cm";

    $weightKg = ($wUnit === "lb") ? ($weight / 2.205) : $weight;
    if ($hUnit === "cm") {
        $heightM = $height / 100;
    } elseif ($hUnit === "inch") {
        $heightM = ($height * 2.54) / 100;
    } else {
        $heightM = ($height * 12 * 2.54) / 100;
    }

    if ($heightM > 0) {
        $bmi = $weightKg / ($heightM * $heightM);
        if ($bmi < 18.5) {
            $category = "Under Healthy weight";
        } elseif ($bmi < 25) {
            $category = "Healthy Weight";
        } elseif ($bmi < 30) {
            $category = "Overweight";
        } elseif ($bmi < 35) {
            $category = "Obese I";
        } elseif ($bmi < 40) {
            $category = "Obese II";
        } else {
            $category = "Obese III";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>BMI Calculation</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    .box { max-width: 480px; border: 1px solid #ccc; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
  </style>
</head>
<body>
<div class="box">
  <h2>BMI Calculator</h2>
  <form method="post">
    <p>
      Weight:
      <input type="number" step="0.1" name="weight" value="<?php echo htmlspecialchars((string)$weight); ?>" required>
      <select name="w_unit">
        <option value="kg" <?php if ($wUnit == "kg") echo "selected"; ?>>Kg</option>
        <option value="lb" <?php if ($wUnit == "lb") echo "selected"; ?>>Pounds</option>
      </select>
    </p>
    <p>
      Height:
      <input type="number" step="0.1" name="height" value="<?php echo htmlspecialchars((string)$height); ?>" required>
      <select name="h_unit">
        <option value="cm" <?php if ($hUnit == "cm") echo "selected"; ?>>cm</option>
        <option value="inch" <?php if ($hUnit == "inch") echo "selected"; ?>>inch</option>
        <option value="feet" <?php if ($hUnit == "feet") echo "selected"; ?>>feet</option>
      </select>
    </p>
    <button type="submit">Submit</button>
    <button type="reset">Clear</button>
  </form>

  <?php if ($bmi !== null): ?>
    <table>
      <tr><th>BMI Value</th><td><?php echo number_format($bmi, 2); ?></td></tr>
      <tr><th>Category</th><td><strong><?php echo $category; ?></strong></td></tr>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
