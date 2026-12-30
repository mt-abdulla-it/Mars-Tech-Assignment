<?php
$packages = [
    "Basic" => 760,
    "Web Lite" => 1520,
    "Any Blast" => 2340,
    "Family Plan" => 3790,
];

$summary = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $package = $_POST["package"] ?? "Basic";
    $extraGb = max(0, (int)($_POST["extra_gb"] ?? 0));
    $isFiber = isset($_POST["fiber"]);

    $rental = $packages[$package] ?? 760;
    $fiberCharge = $isFiber ? 760 : 0;

    $gb = $extraGb;
    $extraCharge = 0;

    if ($gb > 0) {
        $tier1 = min($gb, 4);
        $extraCharge += $tier1 * 100;
        $gb -= $tier1;
    }
    if ($gb > 0) {
        $tier2 = min($gb, 15);
        $extraCharge += $tier2 * 85;
        $gb -= $tier2;
    }
    if ($gb > 0) {
        $tier3 = min($gb, 30);
        $extraCharge += $tier3 * 75;
        $gb -= $tier3;
    }
    if ($gb > 0) {
        $extraCharge += $gb * 60;
    }

    $total = $rental + $fiberCharge + $extraCharge;
    $summary = [
        "package" => $package,
        "rental" => $rental,
        "fiber" => $fiberCharge,
        "extra_gb" => $extraGb,
        "extra_charge" => $extraCharge,
        "total" => $total,
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Internet Usage Summary</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    .box { max-width: 480px; border: 1px solid #ccc; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 15px; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
  </style>
</head>
<body>
<div class="box">
  <h2>Internet Usage &amp; Billing</h2>
  <form method="post">
    <p>
      Internet Package:
      <select name="package">
        <?php foreach ($packages as $p => $r) echo "<option value='$p'>$p (Rs. $r)</option>"; ?>
      </select>
    </p>
    <p>
      Extra Data Used (GB):
      <input type="number" name="extra_gb" min="0" value="0">
    </p>
    <p>
      <input type="checkbox" name="fiber" value="1"> Fiber Connection (+Rs. 760)
    </p>
    <button type="submit">Calculate</button>
  </form>

  <?php if ($summary !== null): ?>
    <table>
      <tr><th>Package</th><td><?php echo $summary["package"]; ?> (Rs. <?php echo $summary["rental"]; ?>)</td></tr>
      <tr><th>Fiber Rental</th><td>Rs. <?php echo $summary["fiber"]; ?></td></tr>
      <tr><th>Extra GB (<?php echo $summary["extra_gb"]; ?> GB)</th><td>Rs. <?php echo $summary["extra_charge"]; ?></td></tr>
      <tr><th>Total Bill</th><td><strong>Rs. <?php echo number_format($summary["total"], 2); ?></strong></td></tr>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
