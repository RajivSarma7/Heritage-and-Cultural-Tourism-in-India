<?php
require 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');
$package_id = intval($_GET['package_id'] ?? $_POST['package_id'] ?? 0);
$user_id = $_SESSION['user_id'];

// fetch package
$ps = $mysqli->prepare('SELECT p.package_name,p.total_amount,t.tour_name FROM packages p JOIN tours t ON p.tour_id=t.tour_id WHERE p.package_id=?');
$ps->bind_param('i',$package_id); $ps->execute(); $ps->bind_result($pname,$amount,$tourname); $ps->fetch(); $ps->close();

// guides and transports for selection
$guides = $mysqli->query('SELECT * FROM guides');
$trans = $mysqli->query('SELECT * FROM transports');

if ($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['confirm'])) {
    $guide_id = ($_POST['guide_id']==='')?null:intval($_POST['guide_id']);
    $transport_id = ($_POST['transport_id']==='')?null:intval($_POST['transport_id']);
    $persons = intval($_POST['persons']);
    $start = $_POST['start_date']; $end = $_POST['end_date'];
    // insert booking
    $b = $mysqli->prepare('INSERT INTO bookings (user_id,package_id,guide_id,transport_id,number_of_persons,start_date,end_date) VALUES (?,?,?,?,?,?,?)');
    $b->bind_param('iiiiiis',$user_id,$package_id,$guide_id,$transport_id,$persons,$start,$end); // guide/transport might be null -> handled as 0 if null
    $b->execute();
    $booking_id = $b->insert_id;
    $b->close();
    // payment record
    $pay_stmt = $mysqli->prepare('INSERT INTO payments (booking_id,amount,status) VALUES (?,?,?)');
    $pay_stmt->bind_param('ids',$booking_id,$amount,$status);
    $status = 'Pending';
    $pay_stmt->execute();
    $pay_stmt->close();
    header('Location: booking_success.php?booking_id='.$booking_id);
    exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Book Package</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="container">
<h2>Booking: <?php echo htmlspecialchars($pname); ?> (<?php echo htmlspecialchars($tourname); ?>)</h2>
<p>Amount: ₹<?php echo $amount;?></p>
<form method="post">
<input type="hidden" name="package_id" value="<?php echo $package_id;?>">
<label>Guide (optional)</label>
<select name="guide_id">
  <option value="">-- No guide --</option>
  <?php while($g = $guides->fetch_assoc()): ?>
    <option value="<?php echo $g['guide_id'];?>"><?php echo htmlspecialchars($g['name'].' ('.$g['phone'].')');?></option>
  <?php endwhile;?>
</select>

<label>Transport (optional)</label>
<select name="transport_id">
  <option value="">-- No transport --</option>
  <?php while($t = $trans->fetch_assoc()): ?>
    <option value="<?php echo $t['transport_id'];?>"><?php echo htmlspecialchars($t['mode'].' ('.$t['vehicle_id'].')');?></option>
  <?php endwhile;?>
</select>

<label>Number of persons</label><input name="persons" type="number" value="1" min="1">
<label>Start date</label><input name="start_date" type="date" required>
<label>End date</label><input name="end_date" type="date" required>

<h3>Payment</h3>
<p>Amount to pay: ₹<?php echo $amount;?></p>
<label>Payment method (demo)</label>
<select name="pay_method"><option>Card</option><option>UPI</option><option>Netbanking</option></select>

<button type="submit" name="confirm">Confirm Booking & Pay</button>
</form>
<p><a href="packages.php?tour_id=1">Back</a></p>
</div></body></html>
