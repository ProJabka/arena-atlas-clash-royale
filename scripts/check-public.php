<?php

// A separate OpenSSL client avoids Windows Schannel TLS shutdown errors.
$url = $argv[1] ?? '';
$bundle = $argv[2] ?? '';
if (!filter_var($url, FILTER_VALIDATE_URL) || parse_url($url, PHP_URL_SCHEME) !== 'https') {
    fwrite(STDERR, "Invalid HTTPS URL.\n");
    exit(1);
}
$handle = curl_init($url);
$received = '';
curl_setopt_array($handle, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CONNECTTIMEOUT => 8,
    CURLOPT_TIMEOUT => 15,
    CURLOPT_HTTPHEADER => ['X-Pinggy-No-Screen: true'],
    CURLOPT_CAINFO => $bundle,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_SSLVERSION => CURL_SSLVERSION_TLSv1_2 | CURL_SSLVERSION_MAX_TLSv1_2,
    CURLOPT_WRITEFUNCTION => static function ($handle, string $chunk) use (&$received): int {
        $received .= $chunk;
        return strlen($chunk);
    },
]);
$body = curl_exec($handle);
$status = curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
$error = curl_error($handle);
$certificateValid = curl_getinfo($handle, CURLINFO_SSL_VERIFYRESULT) === 0;
$complete = str_contains($received, 'Application up') && str_ends_with(trim($received), '</html>');
// Some free tunnel edges omit TLS close_notify after a complete HTML response.
// Accept that specific transport shutdown only after verified TLS + full page.
$validTransfer = $body !== false || curl_errno($handle) === CURLE_RECV_ERROR;
if (!$validTransfer || !$certificateValid || $status !== 200 || !$complete) {
    fwrite(STDERR, "Public health check: HTTP $status. $error\n");
    exit(1);
}
echo "Public health check: HTTP 200, Laravel responded over verified HTTPS.\n";
