<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$booking_id = intval($_GET['booking_id']);
$stm = $mysqli->prepare('SELECT b.booking_id,u.name,t.tour_name,p.package_name,p.total_amount FROM bookings b JOIN users u ON b.user_id=u.user_id JOIN packages p ON b.package_id=p.package_id JOIN tours t ON p.tour_id=t.tour_id WHERE b.booking_id=?');
$stm->bind_param('i',$booking_id); $stm->execute(); $res=$stm->get_result(); $row=$res->fetch_assoc();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Success</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container">
<h2>Booking Confirmed</h2>
<p>Booking ID: <?php echo $row['booking_id'];?></p>
<p>User: <?php echo htmlspecialchars($row['name']);?></p>
<p>Tour: <?php echo htmlspecialchars($row['tour_name']);?> | Package: <?php echo htmlspecialchars($row['package_name']);?> | Amount: ₹<?php echo $row['total_amount'];?></p>
<p><a href="index.php">Go to Home</a> | <a href="history.php">My Bookings</a></p>
</div></body></html>
