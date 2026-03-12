<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$tour_id = intval($_GET['tour_id']);
$tstmt = $mysqli->prepare('SELECT tour_name FROM tours WHERE tour_id=?');
$tstmt->bind_param('i',$tour_id); $tstmt->execute(); $tstmt->bind_result($tname); $tstmt->fetch(); $tstmt->close();

$pstmt = $mysqli->prepare('SELECT package_id,package_name,total_amount,hotel_info,transport_info FROM packages WHERE tour_id=?');
$pstmt->bind_param('i',$tour_id); $pstmt->execute(); $pres = $pstmt->get_result();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Packages</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container">
<h1>Packages for: <?php echo htmlspecialchars($tname);?></h1>
<p><a href="tours.php">Back to Tours</a></p>
<?php while($p = $pres->fetch_assoc()): ?>
  <div class="card">
    <h3><?php echo htmlspecialchars($p['package_name']);?> - ₹<?php echo $p['total_amount'];?></h3>
    <p class="meta">Hotel: <?php echo htmlspecialchars($p['hotel_info']);?> | Transport: <?php echo htmlspecialchars($p['transport_info']);?></p>
    <?php
      // fetch places for this package
      $places_stmt = $mysqli->prepare('SELECT place_name, description FROM places WHERE package_id = ?');
      $places_stmt->bind_param('i', $p['package_id']);
      $places_stmt->execute();
      $places_res = $places_stmt->get_result();
      if ($places_res->num_rows > 0) {
          echo '<h4>Places visited:</h4><ul>';
          while($pl = $places_res->fetch_assoc()) {
              echo '<li><strong>'.htmlspecialchars($pl['place_name']).'</strong>';
              if (!empty($pl['description'])) echo ' - '.htmlspecialchars($pl['description']);
              echo '</li>';
          }
          echo '</ul>';
      } else {
          echo '<p class="meta">No places listed for this package.</p>';
      }
      $places_stmt->close();
    ?>
    <p><a href="book.php?package_id=<?php echo $p['package_id'];?>">Book this package</a></p>
  </div>
<?php endwhile; ?>
</div></body></html>
