<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "haveli_grill");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$persons = $_POST['person'];
$date = $_POST['reservation-date'];
$time = $_POST['reservation-time'];
$message = $_POST['message'];

$success = false;
$error_message = "";

// 🔥 CHECK DAILY LIMIT (10 RESERVATIONS PER DAY)
$checkLimit = $conn->prepare("SELECT COUNT(*) FROM reservations WHERE reservation_date = ?");
$checkLimit->bind_param("s", $date);
$checkLimit->execute();
$checkLimit->bind_result($count);
$checkLimit->fetch();
$checkLimit->close();

if ($count >= 10) {
    // Limit reached
    $error_message = "Sorry! Reservations for this date are full (10 tables booked).";
    $success = false;

} else {

    // Insert into database
    $sql = "INSERT INTO reservations (name, phone, persons, reservation_date, reservation_time, message)
            VALUES ('$name', '$phone', '$persons', '$date', '$time', '$message')";

    if ($conn->query($sql) === TRUE) {
        $success = true;
    }
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reservation Status - Haveli Grill</title>

  <style>
    :root {
      --gold: #c8a96a;
      --dark: #0b0b0b;
      --card: rgba(20, 20, 20, 0.92);
      --border: rgba(255, 255, 255, 0.12);
      --success: #3ddc84;
      --error: #ff6b6b;
      --card-shadow: rgba(0,0,0,0.7);
    }

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: "DM Sans", "Poppins", sans-serif;
      color: #fff;
      padding: 20px;
      background:
        linear-gradient(rgba(0,0,0,0.78), rgba(0,0,0,0.9)),
        url('assets/images/hero-slider-2.jpg') center/cover no-repeat fixed;
    }

    /* =========================
       MAIN BOX
       ========================= */
    .box {
      width: 100%;
      max-width: 520px;
      padding: 40px 38px;
      background: linear-gradient(145deg, #111, #1a1a1a);
      border: 1px solid var(--border);
      border-radius: 14px;
      text-align: center;
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(10px);
      box-shadow: 0 6px 15px var(--card-shadow);
      transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
      animation: fadeUp 0.8s ease;
    }

    .box::after {
      content: "";
      position: absolute;
      inset: -50%;
      background: rgba(200,169,106,0.05);
      transform: rotate(45deg);
      transition: all 0.5s ease;
      pointer-events: none;
    }

    .box:hover {
      transform: translateY(-8px) scale(1.02);
      border-color: var(--gold);
      box-shadow: 0 12px 30px rgba(200,169,106,0.35);
    }

    .box:hover::after {
      inset: -20%;
      background: rgba(200,169,106,0.15);
    }

    .box::before {
      content: "";
      position: absolute;
      top: 0;
      left: 50%;
      width: 150px;
      height: 2px;
      background: linear-gradient(to right, transparent, var(--gold), transparent);
      transform: translateX(-50%);
    }

    /* TITLE & TEXT */
    .title {
      font-size: 30px;
      letter-spacing: 2px;
      color: var(--gold);
      margin-bottom: 10px;
      font-weight: 600;
    }

    .divider {
      width: 60px;
      height: 3px;
      background: var(--gold);
      margin: 14px auto 22px;
      border-radius: 2px;
    }

    .success, .error {
      font-size: 20px;
      margin-bottom: 12px;
      font-weight: 500;
    }

    .success { color: var(--success); }
    .error { color: var(--error); }

    p {
      font-size: 15px;
      color: #ccc;
      line-height: 1.7;
      margin: 0;
    }

    /* =========================
       UPDATED BUTTON (NO SHIMMER)
       ========================= */
    a {
      display: inline-block;
      margin-top: 30px;
      padding: 14px 40px;
      font-size: 15px;
      letter-spacing: 1px;
      color: #000;
      background: linear-gradient(135deg, #d6b46f, #b89a55);
      text-decoration: none;
      font-weight: 700;
      border-radius: 30px;
      box-shadow: 0 8px 20px rgba(200,169,106,0.35);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    a:hover {
      transform: translateY(-4px) scale(1.05);
      box-shadow: 0 14px 35px rgba(200,169,106,0.55);
    }

    /* ANIMATIONS */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(30px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
      .box { padding: 32px 26px; }
      .title { font-size: 26px; }
    }

    @media (max-width: 480px) {
      body { padding: 15px; }
      .box { padding: 28px 22px; }
      .title { font-size: 22px; }
      p { font-size: 14px; }
      a { padding: 12px 32px; font-size: 14px; }
    }
  </style>
</head>

<body>

  <div class="box">
    <div class="title">🍽 Haveli Grill</div>
    <div class="divider"></div>

    <?php if ($success) { ?>
      <div class="success">Your Reservation Has Been Saved!</div>
      <p>
        Thank you for choosing Haveli Grill.<br>
        We look forward to serving you.
      </p>
    <?php } else { ?>
      <div class="error">Error Saving Reservation</div>
      <p>
        Please try again later or contact restaurant support.
      </p>
    <?php } ?>

    <a href="index.html">Return to Home</a>
  </div>

</body>
</html>

