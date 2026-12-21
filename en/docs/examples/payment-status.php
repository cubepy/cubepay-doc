<?php
declare(strict_types=1);
// PHP 8.1+ with cURL. One lookup only. Never deliver goods here.
$token = getenv('CUBEPAY_API_TOKEN');
$authority = getenv('CUBEPAY_AUTHORITY');
if (!$token || !$authority || !preg_match('/^[a-f0-9]{50}$/D', $authority)) {
    fwrite(STDERR, "Set CUBEPAY_API_TOKEN and CUBEPAY_AUTHORITY.\n");
    exit(1);
}
$ch = curl_init('https://cubevps.ir/smspay/api/payment-status.php');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['authority' => $authority]),
    CURLOPT_HTTPHEADER => ["Authorization: Bearer $token", "Content-Type: application/json"],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_TIMEOUT => 10,
]);
$raw = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
$data = json_decode((string) $raw, true);
if ($code === 429) {
    fwrite(STDERR, "Retry after " . (int) ($data['retry_after'] ?? 60) . " seconds.\n");
    exit(1);
}
$states = ['pending', 'paid', 'verified', 'expired', 'failed'];
if ($code !== 200 || ($data['success'] ?? false) !== true
    || !in_array($data['status'] ?? null, $states, true) || !is_bool($data['is_test'] ?? null)) {
    fwrite(STDERR, "Status unknown (HTTP $code).\n");
    exit(1);
}
echo ($data['is_test'] ? 'test' : 'live') . ' ' . $data['status'] . PHP_EOL;
