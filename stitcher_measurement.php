<?php
require 'database/connection.php';
$order_id = intval($_GET['order_id'] ?? 0);
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $order_id = intval($_POST['order_id']);
    $chest = $conn->real_escape_string($_POST['chest']);
    $waist = $conn->real_escape_string($_POST['waist']);
    $shoulder = $conn->real_escape_string($_POST['shoulder']);
    $sleeve = $conn->real_escape_string($_POST['sleeve']);
    $inseam = $conn->real_escape_string($_POST['inseam']);
    $notes = $conn->real_escape_string($_POST['notes']);
    $ins = $conn->prepare("INSERT INTO measurements (order_id,chest,waist,shoulder,sleeve,inseam,notes) VALUES (?,?,?,?,?,?,?)");
    $ins->bind_param('issssss',$order_id,$chest,$waist,$shoulder,$sleeve,$inseam,$notes);
    $ins->execute();
    // update order status
    $conn->query("UPDATE orders SET status='measurements-taken' WHERE id=".$order_id);
    echo '<div class="container"><div class="alert alert-success">Measurements saved. Thank you.</div></div>';
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Enter Measurements</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body>
<div class="container py-4">
  <h3>Enter Measurements for Order #<?php echo $order_id; ?></h3>
  <form method="post">
    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
    <div class="mb-2"><input name="chest" class="form-control" placeholder="Chest"></div>
    <div class="mb-2"><input name="waist" class="form-control" placeholder="Waist"></div>
    <div class="mb-2"><input name="shoulder" class="form-control" placeholder="Shoulder"></div>
    <div class="mb-2"><input name="sleeve" class="form-control" placeholder="Sleeve"></div>
    <div class="mb-2"><input name="inseam" class="form-control" placeholder="Inseam / Trouser length"></div>
    <div class="mb-2"><textarea name="notes" class="form-control" placeholder="Notes"></textarea></div>
    <button class="btn btn-primary">Save Measurements</button>
  </form>
</div>
</body>
</html>
