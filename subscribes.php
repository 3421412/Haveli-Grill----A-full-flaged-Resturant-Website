<?php
// Database connection
$conn = mysqli_connect("localhost", "root", "", "haveli_grill");

$success = false;
$error_message = "";

// Check connection
if (!$conn) {
    $error_message = "Database connection failed.";
    exit;
}

// Get email safely
$email = $_POST['email_address'] ?? '';

// Validate email
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error_message = "Invalid email address.";
} else {

    // Check if email already exists
    $stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $error_message = "This email is already subscribed.";
    } else {

        // Insert email
        $insert = $conn->prepare("INSERT INTO subscribers (email) VALUES (?)");
        $insert->bind_param("s", $email);

        if ($insert->execute()) {
            $success = true;
        } else {
            $error_message = "Something went wrong. Please try again.";
        }

        $insert->close();
    }

    $stmt->close();
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Subscription - Haveli Grill</title>

<style>
/* === YOUR ORIGINAL CSS (UNCHANGED) === */
:root {
  --gold: #c8a96a;
  --dark: #0b0b0b;
  --card: rgba(20, 20, 20, 0.92);
  --border: rgba(255, 255, 255, 0.12);
  --success: #3ddc84;
  --error: #ff6b6b;
  --card-shadow: rgba(0,0,0,0.7);
}

* { box-sizing: border-box; }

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
   MAIN BOX (ANIMATED)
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
  animation: fadeUp 0.8s ease;
  transition: transform 0.35s ease, box-shadow 0.35s ease, border-color 0.35s ease;
}

/* GOLD OVERLAY */
.box::after {
  content: "";
  position: absolute;
  inset: -50%;
  background: rgba(200,169,106,0.05);
  transform: rotate(45deg);
  transition: all 0.5s ease;
  pointer-events: none;
}

/* TOP GOLD LINE */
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

/* HOVER EFFECT */
.box:hover {
  transform: translateY(-8px) scale(1.02);
  border-color: var(--gold);
  box-shadow: 0 12px 30px rgba(200,169,106,0.35);
}

.box:hover::after {
  inset: -20%;
  background: rgba(200,169,106,0.15);
}

/* TEXT */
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

.success { color: var(--success); font-size: 20px; font-weight: 500; }
.error { color: var(--error); font-size: 20px; font-weight: 500; }

p {
  font-size: 15px;
  color: #ccc;
  line-height: 1.7;
}

/* BUTTON ANIMATION */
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

/* ENTRY ANIMATION */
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
  <div class="title">📩 Haveli Grill</div>
  <div class="divider"></div>
  <?php if ($success): ?>
      <div class="success">Subscription Successful!</div>
      <p>
        Thank you for subscribing to our Subscription.<br>
        Stay tuned for offers & updates!
      </p>
  <?php else: ?>
      <div class="error">Subscription Failed</div>
      <p><?= htmlspecialchars($error_message) ?></p>
  <?php endif; ?>
  <a href="index.html">Return to Home</a>
</div>
</body>
</html>

