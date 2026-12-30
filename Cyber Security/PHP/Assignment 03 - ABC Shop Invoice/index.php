<?php
$items = [
    ["name" => "Pen", "price" => 25],
    ["name" => "Pencil", "price" => 15],
    ["name" => "Eraser", "price" => 10],
    ["name" => "Notebook", "price" => 120],
];

$invoice = [];
$grandTotal = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["qty"])) {
    foreach ($items as $i => $item) {
        $qty = (int)($_POST["qty"][$i] ?? 0);
        if ($qty <= 0) continue;

        $unitPrice = $item["price"];
        $total = $qty * $unitPrice;
        $free = 0;

        if ($qty > 50) {
            $free = intdiv($qty, 30) * 5;
        } elseif ($qty > 20) {
            $total = $total * 0.90;
        } elseif ($qty > 10) {
            $total = $total * 0.98;
        }

        $invoice[] = [
            "name" => $item["name"],
            "qty" => $qty,
            "free" => $free,
            "unit" => $unitPrice,
            "total" => $total,
        ];
        $grandTotal += $total;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>ABC Shop Invoice</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    table { border-collapse: collapse; width: 520px; margin-bottom: 15px; }
    th, td { border: 1px solid #999; padding: 8px; text-align: left; }
  </style>
</head>
<body>
  <h2>ABC Shop — Order Form</h2>
  <form method="post">
    <table>
      <tr><th>Item</th><th>Unit Price (Rs.)</th><th>Quantity</th></tr>
      <?php foreach ($items as $i => $item): ?>
        <tr>
          <td><?php echo $item["name"]; ?></td>
          <td><?php echo $item["price"]; ?></td>
          <td><input type="number" name="qty[<?php echo $i; ?>]" min="0" value="0"></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <button type="submit">Submit</button>
    <button type="reset">Clear</button>
  </form>

  <?php if (!empty($invoice)): ?>
    <h3>ABC Shop Invoice</h3>
    <table>
      <tr><th>Item</th><th>Qty</th><th>Free</th><th>Total Price (Rs.)</th></tr>
      <?php foreach ($invoice as $row): ?>
        <tr>
          <td><?php echo $row["name"]; ?></td>
          <td><?php echo $row["qty"]; ?></td>
          <td><?php echo $row["free"]; ?></td>
          <td><?php echo number_format($row["total"], 2); ?></td>
        </tr>
      <?php endforeach; ?>
      <tr>
        <th colspan="3">Grand Total</th>
        <th>Rs. <?php echo number_format($grandTotal, 2); ?></th>
      </tr>
    </table>
  <?php endif; ?>
</body>
</html>
