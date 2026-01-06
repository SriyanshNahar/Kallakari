<?php
session_start();
require '../database/connection.php';
if(!isset($_SESSION['admin_id'])){ header('Location: login.php'); exit; }
$id = intval($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT o.*, c.*, p.name as product_name FROM orders o LEFT JOIN customers c ON o.customer_id=c.id LEFT JOIN products p ON o.product_id=p.id WHERE o.id=?");
$stmt->bind_param('i',$id);
$stmt->execute();
$res = $stmt->get_result();
$o = $res->fetch_assoc();
if(!$o){ echo 'Order not found'; exit; }
$measure = $conn->query("SELECT * FROM measurements WHERE order_id=".$id);
$m = $measure->fetch_assoc();
$stitchers = $conn->query("SELECT * FROM stitchers");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>View Order</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>Order #<?php echo $o['id']; ?> - <?php echo htmlspecialchars($o['product_name']); ?></h3>
  <p><strong>Customer:</strong> <?php echo htmlspecialchars($o['name']); ?> / <?php echo htmlspecialchars($o['phone']); ?></p>
  <p><strong>Address:</strong> <?php echo nl2br(htmlspecialchars($o['address'])); ?></p>
  <p><strong>Status:</strong> <?php echo htmlspecialchars($o['status']); ?></p>
  <hr>
  <h5>Measurements</h5>
  <?php if($m): ?>
    <ul>
      <li>Chest: <?php echo htmlspecialchars($m['chest']); ?></li>
      <li>Waist: <?php echo htmlspecialchars($m['waist']); ?></li>
      <li>Shoulder: <?php echo htmlspecialchars($m['shoulder']); ?></li>
      <li>Sleeve: <?php echo htmlspecialchars($m['sleeve']); ?></li>
    </ul>
  <?php else: ?>
    <p>No measurements recorded.</p>
  <?php endif; ?>
  <hr>
  <h5>Assign Stitcher</h5>
  <form method="post" action="assign_stitcher.php">
    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
    <select name="stitcher_id" class="form-select mb-2">
      <?php while($s = $stitchers->fetch_assoc()): ?>
        <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']) . ' - ' . htmlspecialchars($s['phone']); ?></option>
      <?php endwhile; ?>
    </select>
    <button class="btn btn-primary">Assign</button>
  </form>
</div>
</body>
</html>
