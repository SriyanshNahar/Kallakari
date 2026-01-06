<?php
session_start();
require '../database/connection.php';
if(!isset($_SESSION['admin_id'])){ header('Location: login.php'); exit; }
$res = $conn->query("SELECT o.*, c.name as customer_name, p.name as product_name FROM orders o LEFT JOIN customers c ON o.customer_id=c.id LEFT JOIN products p ON o.product_id=p.id ORDER BY o.created_at DESC");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
  <h3>Orders</h3>
  <table class="table table-bordered">
    <thead><tr><th>ID</th><th>Customer</th><th>Product</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
    <?php while($o = $res->fetch_assoc()): ?>
      <tr>
        <td><?php echo $o['id']; ?></td>
        <td><?php echo htmlspecialchars($o['customer_name']); ?><br><?php echo htmlspecialchars($o['created_at']); ?></td>
        <td><?php echo htmlspecialchars($o['product_name']); ?></td>
        <td><?php echo htmlspecialchars($o['status']); ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="view_order.php?id=<?php echo $o['id']; ?>">View</a>
          <a class="btn btn-sm btn-success" href="update_status.php?id=<?php echo $o['id']; ?>&status=in-production">Mark In Production</a>
          <a class="btn btn-sm btn-warning" href="update_status.php?id=<?php echo $o['id']; ?>&status=shipped">Mark Shipped</a>
        </td>
      </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</div>
</body>
</html>
