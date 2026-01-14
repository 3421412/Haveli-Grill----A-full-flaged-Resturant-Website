<?php
// Database Connection
$conn = new mysqli("localhost", "root", "", "haveli_grill");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM reservations ORDER BY id DESC");

// NEW: Count reservations per date
$countQuery = $conn->query("SELECT reservation_date, COUNT(*) AS total FROM reservations GROUP BY reservation_date");
$remaining = [];
while ($c = $countQuery->fetch_assoc()) {
    $remaining[$c['reservation_date']] = 10 - $c['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Reservations</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">

    <style>
:root {
    --gold: #c8a96a;
    --black: #0b0b0b;
    --dark-gray: #1a1a1a;
    --border: rgba(255,255,255,0.1);
    --card-shadow: rgba(0, 0, 0, 0.7);
}

/* ------------------------------ */
/* BODY & BACKGROUND              */
/* ------------------------------ */
html, body {
    height: 100%;
    margin: 0;
}

body {
    font-family: "DM Sans", Arial, sans-serif;
    display: flex;
    flex-direction: column;
    color: #ddd;

    background:
        linear-gradient(120deg, rgba(11,11,11,0.85), rgba(26,26,26,0.85)),
        url("https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSvC1pGhW7_BRwnGuBguLE99tfA0faYflekCA&s");
    background-size: cover;
    background-position: center;
    background-attachment: fixed;
    background-repeat: no-repeat;

    transition: background 0.3s;
}

/* ------------------------------ */
/* NAVBAR                         */
/* ------------------------------ */
.navbar {
    background: #111;
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid var(--border);
    box-shadow: 0 3px 10px var(--card-shadow);
}

.navbar .brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.navbar .brand img {
    height: 40px;
    transition: transform 0.3s;
}

.navbar .brand img:hover {
    transform: rotate(10deg) scale(1.1);
}

.navbar h2 {
    margin: 0;
    font-weight: 700;
    letter-spacing: 1px;
    font-size: 22px;
    color: var(--gold);
    text-shadow: 3px 3px 8px rgba(0,0,0,1);
}

.navbar a {
    color: #ddd;
    text-decoration: none;
    font-size: 16px;
    font-weight: 700;
    transition: color 0.3s;
}

.navbar a:hover {
    color: var(--gold);
}

/* ------------------------------ */
/* SHIMMER TEXT (FIXED)           */
/* ------------------------------ */
.shimmer-text {
    background: linear-gradient(90deg, #b79450, #e6e6e6, #b79450);
    background-size: 200% 100%;

    background-clip: text;                 /* standard */
    -webkit-background-clip: text;         /* Safari */
    color: transparent;
    -webkit-text-fill-color: transparent;

    animation: shimmer 3s linear infinite;
    filter: brightness(0.9);
}

@keyframes shimmer {
    0%   { background-position: -200% 0; }
    100% { background-position: 200% 0; }
}

/* ------------------------------ */
/* SEARCH BAR                     */
/* ------------------------------ */
.search-container {
    text-align: center;
    margin: 50px 0 40px;
    position: relative;
}

#searchInput {
    width: 40%;
    max-width: 400px;
    padding: 14px 18px 14px 42px;
    font-size: 14px;
    border: 1px solid var(--border);
    background: var(--dark-gray);
    color: #fff;
    border-radius: 25px;
    box-shadow: inset 0 2px 6px rgba(0,0,0,0.5);
    transition: all 0.3s ease;
}

#searchInput:focus {
    border-color: var(--gold);
    outline: none;
    box-shadow: 0 0 10px var(--gold);
}

#searchInput:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(200,169,106,0.5);
    border-color: var(--gold);
}

#searchInput::placeholder {
    color: #aaa;
}

.search-container::before {
    content: "🔍";
    position: absolute;
    left: 50%;
    transform: translate(-190px, -50%);
    top: 50%;
    color: #aaa;
    font-size: 18px;
    pointer-events: none;
}

/* ------------------------------ */
/* GRID & CARDS                   */
/* ------------------------------ */
.reservation-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    padding: 0 60px 60px;
}

.reservation-card {
    background: linear-gradient(145deg, #111, #1a1a1a);
    padding: 24px 26px;
    border: 1px solid var(--border);
    border-radius: 12px;
    box-shadow: 0 6px 15px var(--card-shadow);
    position: relative;
    overflow: hidden;
    transition: all 0.3s ease;
}

.reservation-card::before {
    content: "";
    position: absolute;
    inset: -50%;
    background: rgba(200,169,106,0.05);
    transform: rotate(45deg);
    transition: all 0.5s ease;
}

.reservation-card:hover::before {
    inset: -20%;
    background: rgba(200,169,106,0.15);
}

.reservation-card:hover {
    border-color: var(--gold);
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 10px 25px rgba(200,169,106,0.3);
}

.reservation-card h3 {
    margin-bottom: 14px;
    color: var(--gold);
    font-size: 20px;
    letter-spacing: 1px;
}

.reservation-card p {
    margin: 6px 0;
    font-size: 14px;
    color: #ccc;
}

.reservation-card strong {
    color: #eee;
}

/* ------------------------------ */
/* FOOTER                         */
/* ------------------------------ */

footer {
    background: linear-gradient(180deg, #0e0d0b, #090807);
    text-align: center;
    padding: 38px 20px 32px;
    font-size: 14px;
    letter-spacing: 1px;
    color: #aaa;
    margin-top: auto;
    border-top: 1px solid rgba(200,169,106,0.35);

    box-shadow:
        inset 0 15px 30px rgba(0,0,0,0.6),
        0 -10px 25px rgba(0,0,0,0.9);
}

/* Gold accent line */
footer::before {
    content: "";
    display: block;
    width: 90px;
    height: 2px;
    margin: 0 auto 16px;
    background: linear-gradient(
        90deg,
        transparent,
        var(--gold),
        transparent
    );
}

/* Footer text */
footer p {
    margin: 0 0 12px;
    font-size: 13px;
    color: #b9b9b9;
}

/* Footer links */
.footer-links {
    display: flex;
    justify-content: center;
    gap: 18px;
    flex-wrap: wrap;
}

.footer-links a {
    position: relative;
    font-size: 13px;
    letter-spacing: 0.6px;
    color: #cfcfcf;
    text-decoration: none;
    transition: color 0.3s ease;
}

/* Gold underline hover */
.footer-links a::after {
    content: "";
    position: absolute;
    left: 50%;
    bottom: -4px;
    width: 0;
    height: 1px;
    background: var(--gold);
    transform: translateX(-50%);
    transition: width 0.3s ease;
}

.footer-links a:hover {
    color: var(--gold);
}

.footer-links a:hover::after {
    width: 100%;
}


/* RESPONSIVE FIXES               */
/* ------------------------------ */
@media (max-width: 768px) {
    .navbar {
        flex-direction: column;
        padding: 15px 20px;
        gap: 10px;
    }

    .navbar h2 {
        font-size: 18px;
    }

    #searchInput {
        width: 80%;
    }

    .search-container::before {
        transform: translate(-38vw, -50%);
    }
}

@media (max-width: 480px) {
    #searchInput {
        width: 90%;
        font-size: 14px;
    }
}

@media (max-width: 600px) {
    .reservation-grid {
        padding: 20px;
        grid-template-columns: 1fr;
    }
}
</style>

</head>
<body>

    <div class="navbar">
    <div class="brand">
        <img src="./favicon.svg" alt="Haveli Grill Logo">
        <h2 class="shimmer-text">Haveli Grill - Reservations</h2>
    </div>
    <div><a href="index.html">Home</a></div>
</div>


    <div class="search-container">
    <input type="text" id="searchInput" placeholder="     Search by customer name..." onkeyup="searchReservation()">
</div>

    <div class="reservation-grid" id="reservationGrid">

        <?php while ($row = $result->fetch_assoc()) { ?>

        <div class="reservation-card">
            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
            <p><strong>📞 Phone:</strong> <?php echo htmlspecialchars($row['phone']); ?></p>
            <p><strong>👥 Persons:</strong> <?php echo htmlspecialchars($row['persons']); ?></p>
            <p><strong>📅 Date:</strong> <?php echo htmlspecialchars($row['reservation_date']); ?></p>
            <p><strong>⏰ Time:</strong>
            <?php echo htmlspecialchars(date("g:i a", strtotime($row['reservation_time']))); ?>
             </p>
            <p><strong>💬 Message:</strong> <?php echo htmlspecialchars($row['message']); ?></p>
            <p><strong>🪑 Remaining Tables:</strong> 
              <?php echo $remaining[$row['reservation_date']] ?? 10; ?> / 10</p>
        </div>

        <?php } ?>

    </div>

    <footer>
        <p>2025 Haveli Grill. All Rights Reserved | Crafted by developer <u>Shameer Mallick</u> </p>
        <div class="footer-links">
            <a href="#">Customer Support</a>|
            <a href="#">FAQ</a> |
            <a href="#">About Us</a>
        </div>
    </footer>

    <script>
        function searchReservation() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let cards = document.getElementsByClassName("reservation-card");

            for (let i = 0; i < cards.length; i++) {
                let title = cards[i].getElementsByTagName("h3")[0].innerText.toLowerCase();
                cards[i].style.display = title.includes(input) ? "block" : "none";
            }
        }
    </script>

</body>
</html>

<?php
$conn->close();
?>
