<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
$user_id = $_SESSION['user_id'];
// fetch user and booking history for home page
$user_stmt = $mysqli->prepare('SELECT name FROM users WHERE user_id = ?');
$user_stmt->bind_param('i', $user_id);
$user_stmt->execute();
$user_stmt->bind_result($username);
$user_stmt->fetch();
$user_stmt->close();

$hist_q = $mysqli->prepare('SELECT b.booking_id, t.tour_name, p.package_name, b.start_date, b.end_date, p.total_amount FROM bookings b JOIN packages p ON b.package_id=p.package_id JOIN tours t ON p.tour_id=t.tour_id WHERE b.user_id = ? ORDER BY b.booking_date DESC');
$hist_q->bind_param('i',$user_id);
$hist_q->execute();
$hist_res = $hist_q->get_result();
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Home - Heritage</title>
<link rel="stylesheet" href="assets/style.css"></head>
<body>
<div class="container">
  <h1>Welcome, <?php echo htmlspecialchars($username); ?></h1>
  <p><a href="tours.php">Browse Tours</a> | <a href="history.php">My Bookings</a> | <a href="logout.php">Logout</a></p>

  <h2>Your Recent Tours</h2>
  <?php if ($hist_res->num_rows === 0): ?>
    <p>No previous tours. Book one from <a href="tours.php">Tours</a>.</p>
  <?php else: ?>
    <table>
      <tr><th>Booking ID</th><th>Tour</th><th>Package</th><th>Start</th><th>End</th><th>Amount</th></tr>
      <?php while($row = $hist_res->fetch_assoc()): ?>
        <tr>
          <td><?php echo $row['booking_id'];?></td>
          <td><?php echo htmlspecialchars($row['tour_name']);?></td>
          <td><?php echo htmlspecialchars($row['package_name']);?></td>
          <td><?php echo $row['start_date'];?></td>
          <td><?php echo $row['end_date'];?></td>
          <td><?php echo $row['total_amount'];?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php endif; ?>
</div>
</body>
</html>
