<?php
$bill = null;
$customer = "";
$units = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $customer = trim($_POST["customer"] ?? "");
    $units = (int)($_POST["units"] ?? 0);

    $amount = 0;
    if ($units <= 50) {
        $amount = $units * 3.50;
    } elseif ($units <= 150) {
        $amount = (50 * 3.50) + (($units - 50) * 4.00);
    } elseif ($units <= 250) {
        $amount = (50 * 3.50) + (100 * 4.00) + (($units - 150) * 5.20);
    } else {
        $amount = (50 * 3.50) + (100 * 4.00) + (100 * 5.20) + (($units - 250) * 6.50);
    }

    $bill = $amount;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Electricity Bill Calculation</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    .box { max-width: 450px; border: 1px solid #ccc; padding: 20px; }
    input[type=text], input[type=number] { width: 100%; padding: 6px; margin: 6px 0 12px; box-sizing: border-box; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
  </style>
</head>
<body>
<div class="box">
  <h2>Bill Calculation</h2>
  <form method="post">
    <label>Customer Name</label>
    <input type="text" name="customer" value="<?php echo htmlspecialchars($customer); ?>" required>

    <label>Units Consumed</label>
    <input type="number" name="units" min="0" value="<?php echo htmlspecialchars((string)$units); ?>" required>

    <button type="submit">Calculate Bill</button>
    <button type="reset">Clear</button>
  </form>

  <?php if ($bill !== null): ?>
    <table>
      <tr><th>Customer</th><td><?php echo htmlspecialchars($customer); ?></td></tr>
      <tr><th>Units</th><td><?php echo $units; ?></td></tr>
      <tr><th>Total Bill</th><td><strong>Rs. <?php echo number_format($bill, 2); ?></strong></td></tr>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
