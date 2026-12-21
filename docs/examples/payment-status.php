<?php
declare(strict_types=1);
// PHP 8.1+ with cURL. One lookup only. Never deliver goods here.
$token = getenv('CUBEPAY_API_TOKEN');
$authority = getenv('CUBEPAY_AUTHORITY');
if (!$token || !$authority || !preg_match('/^[a-f0-9]{50}$/D', $authority)) {
    fwrite(STDERR, "Set CUBEPAY_API_TOKEN and CUBEPAY_AUTHORITY.\n");
    exit(1);
}
$retryAfter = null;
$ch = curl_init('https://cubevps.ir/smspay/api/payment-status.php');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['authority' => $authority]),
    CURLOPT_HTTPHEADER => ["Authorization: Bearer $token", "Content-Type: application/json"],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HEADERFUNCTION => static function ($handle, string $header) use (&$retryAfter): int {
        // Reset on each response block (e.g. an interim HTTP 100 response).
        if (stripos($header, 'HTTP/') === 0) {
            $retryAfter = null;
        } elseif (stripos($header, 'Retry-After:') === 0) {
            $retryAfter = trim(substr($header, strlen('Retry-After:')));
        }
        return strlen($header);
    },
    CURLOPT_FOLLOWLOCATION => false,
    CURLOPT_TIMEOUT => 10,
]);
$raw = curl_exec($ch);
$code = curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
if ($code === 429) {
    // The documented header is authoritative; fall back to 60 seconds.
    if ($retryAfter === null || !preg_match('/^0*[1-9][0-9]*$/D', $retryAfter)) {
        $retryAfter = '60';
    }
    fwrite(STDERR, "Retry after $retryAfter seconds.\n");
    exit(1);
}
$data = json_decode((string) $raw, true);
$states = ['pending', 'paid', 'verified', 'expired', 'failed'];
if ($code !== 200 || ($data['success'] ?? false) !== true
    || !in_array($data['status'] ?? null, $states, true) || !is_bool($data['is_test'] ?? null)) {
    fwrite(STDERR, "Status unknown (HTTP $code).\n");
    exit(1);
}
echo ($data['is_test'] ? 'test' : 'live') . ' ' . $data['status'] . PHP_EOL;
