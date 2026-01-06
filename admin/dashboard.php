<?php
session_start();
require '../database/connection.php';
if(!isset($_SESSION['admin_id'])){
    header('Location: login.php');
    exit;
}
$admin = $conn->query("
    SELECT full_name, profile_image 
    FROM admins 
    WHERE id = ".$_SESSION['admin_id']."
")->fetch_assoc();

$adminName  = $admin['full_name'] ?? 'Admin';
$adminImage = !empty($admin['profile_image'])
    ? "../assets/uploads/admins/".$admin['profile_image']
    : "https://ui-avatars.com/api/?name=Admin&background=111827&color=fff";


/* ================= DASHBOARD STATS ================= */
$tot_p = $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
$tot_o = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$pending = $conn->query("
    SELECT COUNT(*) c 
    FROM orders 
    WHERE status='pending-measurement'
")->fetch_assoc()['c'];

/* ================= ORDER STATUS ================= */
$statusData = [
    'Packaging' => 0,
    'Delivered' => 0,
    'Completed' => 0
];

$q = $conn->query("SELECT status, COUNT(*) c FROM orders GROUP BY status");
while ($r = $q->fetch_assoc()) {
    if ($r['status'] === 'pending-measurement') $statusData['Packaging'] = $r['c'];
    if ($r['status'] === 'delivered') $statusData['Delivered'] = $r['c'];
    if ($r['status'] === 'completed') $statusData['Completed'] = $r['c'];
}

/* ================= TOP 5 SELLING ================= */
$topLabels = [];
$topValues = [];

$q2 = $conn->query("
    SELECT p.name, COUNT(o.id) total
    FROM orders o
    JOIN products p ON p.id = o.product_id
    GROUP BY o.product_id
    ORDER BY total DESC
    LIMIT 5
");

while ($r = $q2->fetch_assoc()) {
    $topLabels[] = $r['name'];
    $topValues[] = $r['total'];
}

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Kallakari Admin Panel</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">

<style>
body { background:#f4f5f7; }

.sidebar{
  width:260px; position:fixed; top:0; bottom:0; left:0;
  background:#111827; padding-top:70px; color:white;
}
.sidebar a{
  padding:14px 20px; display:block; color:#d1d5db;
  text-decoration:none; font-weight:500;
  border-left:4px solid transparent;
}
.sidebar a:hover,.sidebar a.active{
  background:#1f2937; color:white;
  border-left:4px solid #facc15;
}
.admin-profile{
  display:flex;
  align-items:center;
  gap:10px;
  cursor:pointer;
  position:relative;
}

.admin-avatar{
  width:40px;
  height:40px;
  border-radius:50%;
  object-fit:cover;
  border:2px solid #e5e7eb;
}

.admin-name{
  font-weight:600;
}

.admin-dropdown{
  position:absolute;
  top:55px;
  right:0;
  background:white;
  border-radius:8px;
  width:200px;
  box-shadow:0 10px 25px rgba(0,0,0,.15);
  display:none;
  z-index:9999;
}

.admin-dropdown a{
  display:block;
  padding:10px 15px;
  color:#111827;
  text-decoration:none;
  font-size:14px;
}

.admin-dropdown a:hover{
  background:#f3f4f6;
}

.admin-dropdown hr{
  margin:5px 0;
}

#topbar{
  height:70px; background:white;
  position:fixed; left:260px; right:0; top:0;
  display:flex; align-items:center; justify-content:space-between;
  padding:0 30px;
  box-shadow:0 1px 4px rgba(0,0,0,0.1);
  z-index:1000;
}

#content-area{
  margin-left:260px;
  padding:30px;
  padding-top:110px;   /* 🔥 FIX FOR OVERLAP */
}

.card-box{
  background:white; border-radius:12px;
  box-shadow:0 2px 6px rgba(0,0,0,0.07);
  padding:25px;
}
</style>
</head>

<body>

<!-- ================= SIDEBAR ================= -->
<div class="sidebar">
  <h4 class="text-center mb-4"><i class="bi bi-scissors"></i> KALLAKARI</h4>
  <a href="#" data-page="dashboard" class="active">📊 Dashboard</a>
  <a href="#" data-page="products">🧾 Products</a>
  <a href="#" data-page="add_product">➕ Add Product</a>
  <a href="#" data-page="bulk_upload">📥 Bulk Upload</a>
  <a href="#" data-page="orders">📦 Orders</a>
  <a href="#" data-page="stitchers">🪡 Stitchers</a>
  <a href="logout.php">🚪 Logout</a>
</div>

<!-- ================= TOPBAR ================= -->
<div id="topbar">
  <h5 class="m-0">Admin Panel</h5>
  <div class="admin-profile">
    <img src="<?= $adminImage ?>" class="admin-avatar" id="adminToggle">
    <span class="admin-name"><?= htmlspecialchars($adminName) ?></span>

    <div class="admin-dropdown" id="adminDropdown">
        <a href="#" onclick="loadPage('admin_profile')">
            <i class="bi bi-person"></i> Profile
        </a>
        <a href="#" onclick="loadPage('change_password')">
            <i class="bi bi-key"></i> Change Password
        </a>
        <hr>
        <a href="logout.php" class="text-danger">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </div>
</div>
</div>

<!-- ================= MAIN CONTENT ================= -->
<div id="content-area">
  <div id="page-content">

    <!-- DASHBOARD -->
    <h3 class="fw-bold mb-4">Welcome, Admin 👋</h3>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card-box">
          <h6>Total Products</h6>
          <h2><?= $tot_p ?></h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-box">
          <h6>Total Orders</h6>
          <h2><?= $tot_o ?></h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-box">
          <h6>Pending Measurements</h6>
          <h2><?= $pending ?></h2>
        </div>
      </div>
    </div>

<div class="row g-4 mt-5">

  <!-- ORDER STATUS -->
  <div class="col-md-6">
    <div class="card-box bg-white text-black">
      <h5 class="fw-bold mb-3">Orders Status</h5>
      <canvas id="orderStatusChart" height="180"></canvas>
    </div>
  </div>

  <!-- TOP SELLING -->
  <div class="col-md-6">
    <div class="card-box bg-white text-black">
      <h5 class="fw-bold mb-3">Top 5 Selling Products</h5>
      <canvas id="topSellingChart" height="180"></canvas>
    </div>
  </div>

</div>


  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const adminToggle = document.getElementById('adminToggle');
const adminDropdown = document.getElementById('adminDropdown');

adminToggle.addEventListener('click', function(e){
    e.stopPropagation();
    adminDropdown.style.display =
        adminDropdown.style.display === 'block' ? 'none' : 'block';
});

document.addEventListener('click', function(){
    adminDropdown.style.display = 'none';
});
</script>

<script>
/* ================= ORDER STATUS PIE ================= */
new Chart(document.getElementById('orderStatusChart'), {
    type: 'pie',
    data: {
        labels: ['Packaging', 'Delivered', 'Completed'],
        datasets: [{
            data: <?= json_encode(array_values($statusData)) ?>,
            backgroundColor: ['#facc15', '#38bdf8', '#22c55e']
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: '#000' },
                position: 'right'
            }
        }
    }
});

/* ================= TOP SELLING PIE ================= */
new Chart(document.getElementById('topSellingChart'), {
    type: 'pie',
    data: {
        labels: <?= json_encode($topLabels) ?>,
        datasets: [{
            data: <?= json_encode($topValues) ?>,
            backgroundColor: [
                '#ef4444',
                '#3b82f6',
                '#ec4899',
                '#facc15',
                '#22c55e'
            ]
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: '#000' },
                position: 'right'
            }
        }
    }
});

/* ================= SPA PAGE LOADER ================= */
function loadPage(page){
    fetch(page + ".php", { cache: "no-cache" })
        .then(res => res.text())
        .then(html => {
            document.getElementById("page-content").innerHTML = html;
            window.scrollTo(0,0);
        });
}

document.querySelectorAll('.sidebar a[data-page]').forEach(btn=>{
    btn.addEventListener('click',function(e){
        e.preventDefault();
        document.querySelectorAll('.sidebar a').forEach(b=>b.classList.remove('active'));
        this.classList.add('active');
        loadPage(this.dataset.page);
    });
});
</script>

</body>
</html>
