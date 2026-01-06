<?php
session_start();
require '../database/connection.php';
if (!isset($_SESSION['admin_id'])) exit('Login required');
?>

<div class="card-box" style="max-width:500px;">
    <h3 class="fw-bold mb-4">🔐 Change Password</h3>

    <form action="change_password_process.php" method="POST" id="passForm">

        <label class="fw-semibold">Current Password</label>
        <input type="password" name="current_password" class="form-control mb-3" required>

        <label class="fw-semibold">New Password</label>
        <input type="password" name="new_password" class="form-control mb-3" required minlength="6">

        <label class="fw-semibold">Confirm New Password</label>
        <input type="password" name="confirm_password" class="form-control mb-4" required minlength="6">

        <button class="btn btn-dark w-100">
            <i class="bi bi-shield-lock"></i> Update Password
        </button>
    </form>
</div>
