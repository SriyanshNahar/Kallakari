<?php
session_start();
require '../database/connection.php';
if(!isset($_SESSION['admin_id'])){ header('Location: login.php'); exit; }
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $n = $conn->real_escape_string($_POST['name']);
    $ph = $conn->real_escape_string($_POST['phone']);
    $conn->query("INSERT INTO stitchers (name,phone) VALUES ('".$n."','".$ph."')");
    header('Location: stitchers.php'); exit;
}
$res = $conn->query("SELECT * FROM stitchers");
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Stitchers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body><div class="container py-4">
<h3>Stitchers</h3>
<form method="post" class="mb-3">
  <input name="name" placeholder="Name" class="form-control mb-2" required>
  <input name="phone" placeholder="Phone" class="form-control mb-2" required>
  <button class="btn btn-primary">Add Stitcher</button>
</form>
<table class="table"><thead><tr><th>ID</th><th>Name</th><th>Phone</th></tr></thead><tbody>
<?php while($s = $res->fetch_assoc()): ?>
  <tr><td><?php echo $s['id']; ?></td><td><?php echo htmlspecialchars($s['name']); ?></td><td><?php echo htmlspecialchars($s['phone']); ?></td></tr>
<?php endwhile; ?>
</tbody></table>
</div></body></html>
