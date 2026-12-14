<?php
require "config.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.html");
    exit;
}

$name   = trim($_POST["passenger_name"] ?? "");
$phone  = trim($_POST["phone"] ?? "");
$plate  = strtoupper(trim($_POST["plate_no"] ?? ""));
$route  = trim($_POST["route"] ?? "");
$method = trim($_POST["payment_method"] ?? "");
$mpesa  = strtoupper(trim($_POST["mpesa_code"] ?? ""));
$amount = $_POST["amount"] ?? "";
$date   = $_POST["travel_date"] ?? "";

$errors = [];

if (!preg_match("/^[A-Za-z ]{3,100}$/", $name)) $errors[] = "Invalid name.";
if (!preg_match("/^(07|01)\d{8}$/", $phone)) $errors[] = "Invalid phone number.";
if (!preg_match("/^K[A-Z]{2} ?\d{3}[A-Z]$/", $plate)) $errors[] = "Invalid plate number.";

$routes = ["Nairobi-Thika", "CBD-Rongai", "CBD-Kikuyu", "CBD-Embakasi"];
if (!in_array($route, $routes)) $errors[] = "Invalid route.";

if (!in_array($method, ["M-Pesa", "Cash", "Card"])) $errors[] = "Invalid payment method.";

if ($method === "M-Pesa") {
    if (!preg_match("/^[A-Z0-9]{10}$/", $mpesa)) $errors[] = "Invalid M-Pesa code.";
} else {
    $mpesa = null;
}

if (!is_numeric($amount) || $amount <= 0) $errors[] = "Invalid amount.";

$d = DateTime::createFromFormat("Y-m-d", $date);
if (!$d || $d->format("Y-m-d") !== $date) $errors[] = "Invalid travel date.";

$success = false;

if (empty($errors)) {
    $stmt = $conn->prepare(
        "INSERT INTO payments (passenger_name, phone, plate_no, route, payment_method, mpesa_code, amount, travel_date)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("ssssssds", $name, $phone, $plate, $route, $method, $mpesa, $amount, $date);

    if ($stmt->execute()) {
        $success = true;
    } else {
        $errors[] = "Could not save the payment. Please try again.";
    }
    $stmt->close();
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Payment Result</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="container">
    <?php if ($success): ?>
      <h1>Payment Recorded</h1>
      <p style="text-align:center;">
        Thank you, <?php echo htmlspecialchars($name); ?>. Your fare of
        KES <?php echo htmlspecialchars($amount); ?> for
        <?php echo htmlspecialchars($route); ?> was saved successfully.
      </p>
    <?php else: ?>
      <h1 style="color:#d32f2f;">Submission Failed</h1>
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?php echo htmlspecialchars($err); ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <a href="index.html"><button type="button">Back to Form</button></a>
  </div>
</body>
</html>