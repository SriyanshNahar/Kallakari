<?php
require 'database/connection.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(403);
    exit;
}

$type = $_POST['type'] ?? '';
$identifier = trim($_POST['identifier'] ?? '');

if (!in_array($type, ['phone','email']) || $identifier === '') {
    echo json_encode(['status'=>'error','msg'=>'Invalid request']);
    exit;
}

/* ================= GENERATE OTP ================= */
$otp = rand(100000, 999999);
$expires = date('Y-m-d H:i:s', time() + 300); // 5 minutes

/* ================= SAVE OTP ================= */
$stmt = $conn->prepare("
    INSERT INTO otp_verifications (identifier, otp, type, expires_at)
    VALUES (?, ?, ?, ?)
");
$stmt->bind_param("ssss", $identifier, $otp, $type, $expires);
$stmt->execute();

/* ================= SEND OTP ================= */
if ($type === 'phone') {

    // 🔴 FAST2SMS CONFIG
    $apiKey = "4mqdgGIjPn3tNFXQTrB50kaYh1LieDyOoMVu8C72pzElZJxsUcWionJ7kw4DOSPx5CAcrpqhVY0gsbME";

    $msg = "Your KALLAKARI OTP is $otp. Valid for 5 minutes.";

    $url = "https://www.fast2sms.com/dev/bulkV2";
    $fields = [
        "route" => "otp",
        "numbers" => $identifier,
        "message" => $msg,
        "language" => "english",
        "flash" => "0"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "authorization: $apiKey",
        "content-type: application/json"
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_exec($ch);
    curl_close($ch);

} else {

    /* ================= EMAIL OTP ================= */
    $subject = "Your KALLAKARI OTP";
    $message = "
        <h2>OTP Verification</h2>
        <p>Your OTP is <b>$otp</b></p>
        <p>This OTP is valid for 5 minutes.</p>
    ";

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: KALLAKARI <no-reply@kallakari.com>\r\n";

    mail($identifier, $subject, $message, $headers);
}

echo json_encode(['status'=>'success']);
