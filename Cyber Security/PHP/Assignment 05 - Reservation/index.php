<?php
$rates = [
    "Riverside hotel" => ["Standard Double" => 7500, "Deluxe Twin Room" => 8500, "Executive Suite" => 10000],
    "Lagoon view hotel" => ["Standard Double" => 8500, "Deluxe Twin Room" => 10000, "Executive Suite" => 12500],
    "Nature Villa" => ["Standard Double" => 10000, "Deluxe Twin Room" => 12500, "Executive Suite" => 15000],
    "Beach Resort" => ["Standard Double" => 12500, "Deluxe Twin Room" => 15000, "Executive Suite" => 20000],
];

$activityRates = [
    "Spa" => 5000,
    "Cycling" => 400,
    "Swimming" => 1000,
    "Gym" => 850,
];

$total = null;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hotel = $_POST["hotel"] ?? "Riverside hotel";
    $room = $_POST["room"] ?? "Standard Double";
    $days = max(1, (int)($_POST["days"] ?? 1));
    $board = $_POST["board"] ?? "half";

    $roomCharge = ($rates[$hotel][$room] ?? 0) * $days;
    $boardCharge = ($board === "full") ? 3500 : 0;

    $actCharge = 0;
    foreach ($activityRates as $act => $rate) {
        $hrs = max(0, (int)($_POST["act"][$act] ?? 0));
        $actCharge += $hrs * $rate;
    }

    $total = $roomCharge + $boardCharge + $actCharge;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Hotel Reservation</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 30px; }
    .box { max-width: 520px; border: 1px solid #ccc; padding: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ccc; padding: 6px; text-align: left; }
  </style>
</head>
<body>
<div class="box">
  <h2>Hotel Reservation</h2>
  <form method="post">
    <p>
      Hotel:
      <select name="hotel">
        <?php foreach (array_keys($rates) as $h) echo "<option value='$h'>$h</option>"; ?>
      </select>
    </p>
    <p>
      Room Type:
      <select name="room">
        <option value="Standard Double">Standard Double</option>
        <option value="Deluxe Twin Room">Deluxe Twin Room</option>
        <option value="Executive Suite">Executive Suite</option>
      </select>
    </p>
    <p>
      Number of Days:
      <input type="number" name="days" min="1" value="1">
    </p>
    <p>
      Board:
      <input type="radio" name="board" value="half" checked> Half Board
      <input type="radio" name="board" value="full"> Full Board (+Rs. 3500)
    </p>
    <table>
      <tr><th>Activity</th><th>Rate / hr</th><th>Hours</th></tr>
      <?php foreach ($activityRates as $act => $rate): ?>
        <tr>
          <td><?php echo $act; ?></td>
          <td>Rs. <?php echo $rate; ?></td>
          <td><input type="number" name="act[<?php echo $act; ?>]" min="0" value="0"></td>
        </tr>
      <?php endforeach; ?>
    </table>
    <br>
    <button type="submit">Reserve</button>
  </form>

  <?php if ($total !== null): ?>
    <h3>Total Charges: Rs. <?php echo number_format($total, 2); ?></h3>
  <?php endif; ?>
</div>
</body>
</html>
