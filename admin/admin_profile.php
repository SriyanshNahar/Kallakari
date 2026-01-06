<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit('Login required');

$id = (int)$_SESSION['admin_id'];

$q = $conn->query("SELECT * FROM admins WHERE id=$id LIMIT 1");
if (!$q || $q->num_rows === 0) exit("Admin not found");

$admin = $q->fetch_assoc();

/* COLUMN AUTO-DETECT */
$nameCol = isset($admin['full_name']) ? 'full_name' : 'name';

$name  = $admin[$nameCol] ?? 'Admin';
$email = $admin['email'] ?? '';

$image = !empty($admin['profile_image'])
    ? "../assets/uploads/admins/".$admin['profile_image']
    : "https://ui-avatars.com/api/?name=".urlencode($name)."&background=111827&color=fff";
?>

<div class="card-box">
    <h3 class="fw-bold mb-4">👤 Admin Profile</h3>

    <div class="d-flex align-items-center gap-4 mb-4">
        <img src="<?= $image ?>"
             style="width:120px;height:120px;border-radius:50%;object-fit:cover;border:3px solid #e5e7eb;">
        <div>
            <h4 class="mb-1"><?= htmlspecialchars($name) ?></h4>
            <p class="text-muted mb-0"><?= htmlspecialchars($email) ?></p>
            <span class="badge bg-dark mt-2">Administrator</span>
        </div>
    </div>

    <hr>

    <!-- UPDATE NAME -->
    <h5 class="fw-semibold mb-2">Change Admin Name</h5>
    <form action="update_admin_name.php" method="POST" class="mb-4">
        <input type="text"
               name="admin_name"
               class="form-control mb-2"
               value="<?= htmlspecialchars($name) ?>"
               maxlength="50"
               required>
        <button class="btn btn-dark">
            <i class="bi bi-person-check"></i> Update Name
        </button>
    </form>

    <hr>

    <!-- UPDATE IMAGE -->
    <h5 class="fw-semibold mb-2">Update Profile Image</h5>
    <form action="update_admin_profile.php" method="POST" enctype="multipart/form-data">
        <input type="file" name="profile_image" accept="image/*" class="form-control mb-2" required>
        <button class="btn btn-dark">
            <i class="bi bi-upload"></i> Upload Image
        </button>
    </form>

    <hr>

    <a href="#" onclick="loadPage('change_password')" class="btn btn-outline-dark">
        🔐 Change Password
    </a>
</div>
