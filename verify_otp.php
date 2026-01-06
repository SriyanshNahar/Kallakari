<?php
require 'database/connection.php';
header('Content-Type: application/json');

$type = $_POST['type'] ?? '';
$identifier = trim($_POST['identifier'] ?? '');
$otp = trim($_POST['otp'] ?? '');

if ($type=='' || $identifier=='' || $otp=='') {
    echo json_encode(['status'=>'error','msg'=>'Missing data']);
    exit;
}

$q = $conn->query("
    SELECT * FROM otp_verifications
    WHERE type='$type'
      AND identifier='".$conn->real_escape_string($identifier)."'
      AND is_verified=0
      AND expires_at >= NOW()
    LIMIT 1
");

if (!$q || $q->num_rows==0) {
    echo json_encode(['status'=>'error','msg'=>'OTP expired or not found']);
    exit;
}

$row = $q->fetch_assoc();

/* MAX ATTEMPTS */
if ($row['attempts'] >= 3) {
    echo json_encode(['status'=>'error','msg'=>'Too many attempts']);
    exit;
}

/* CHECK OTP */
if ($row['otp'] !== $otp) {
    $conn->query("
        UPDATE otp_verifications
        SET attempts = attempts + 1
        WHERE id=".$row['id']
    );
    echo json_encode(['status'=>'error','msg'=>'Incorrect OTP']);
    exit;
}

/* SUCCESS */
$conn->query("
    UPDATE otp_verifications
    SET is_verified=1
    WHERE id=".$row['id']
);

echo json_encode(['status'=>'success']);
