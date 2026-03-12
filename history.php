<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$user_id = $_SESSION['user_id'];
$q = $mysqli->prepare('SELECT b.booking_id,t.tour_name,p.package_name,b.start_date,b.end_date, pay.status, pay.amount FROM bookings b JOIN packages p ON b.package_id=p.package_id JOIN tours t ON p.tour_id=t.tour_id LEFT JOIN payments pay ON pay.booking_id=b.booking_id WHERE b.user_id=? ORDER BY b.booking_date DESC');
$q->bind_param('i',$user_id); $q->execute(); $res=$q->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>My Bookings</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container">
<h1>My Bookings</h1><p><a href="index.php">Home</a></p>
<table><tr><th>ID</th><th>Tour</th><th>Package</th><th>Start</th><th>End</th><th>Amount</th><th>Payment Status</th></tr>
<?php while($r=$res->fetch_assoc()): ?>
<tr><td><?php echo $r['booking_id'];?></td><td><?php echo htmlspecialchars($r['tour_name']);?></td><td><?php echo htmlspecialchars($r['package_name']);?></td><td><?php echo $r['start_date'];?></td><td><?php echo $r['end_date'];?></td><td><?php echo $r['amount'];?></td><td><?php echo htmlspecialchars($r['status']);?></td></tr>
<?php endwhile;?>
</table>
</div></body></html>
