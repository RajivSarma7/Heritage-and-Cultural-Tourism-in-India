<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$res = $mysqli->query('SELECT * FROM tours');
?>
<!doctype html><html><head><meta charset="utf-8"><title>Tours</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container">
<h1>Available Tours</h1>
<p><a href="index.php">Home</a></p>
<ul>
<?php while($t = $res->fetch_assoc()): ?>
  <li>
    <strong><?php echo htmlspecialchars($t['tour_name']);?></strong> - <?php echo htmlspecialchars($t['description']);?>
    [ <a href="packages.php?tour_id=<?php echo $t['tour_id'];?>">View Packages</a> ]
  </li>
<?php endwhile; ?>
</ul>
</div></body></html>
