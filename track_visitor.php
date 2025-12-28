<?php
include("include/connection.php");

/* IP DETECTION */
$ip = $_SERVER['HTTP_CLIENT_IP']
    ?? $_SERVER['HTTP_X_FORWARDED_FOR']
    ?? $_SERVER['REMOTE_ADDR']
    ?? 'UNKNOWN';

$page = $_SERVER['REQUEST_URI'] ?? 'UNKNOWN';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'UNKNOWN';

/* DEVICE */
$device = preg_match('/android|iphone|ipad|mobile/i', $user_agent)
    ? 'Mobile'
    : 'Desktop';

/* PREVENT DUPLICATE SAME DAY */
$check = $conn->prepare("
    SELECT id FROM site_visitors 
    WHERE ip_address=? AND page=? AND DATE(visited_at)=CURDATE()
");
$check->bind_param("ss", $ip, $page);
$check->execute();
$check->store_result();

if ($check->num_rows == 0) {
    $stmt = $conn->prepare("
        INSERT INTO site_visitors (ip_address, page, user_agent, device, visited_at)
        VALUES (?, ?, ?, ?, NOW())
    ");
    $stmt->bind_param("ssss", $ip, $page, $user_agent, $device);
    $stmt->execute();
}
