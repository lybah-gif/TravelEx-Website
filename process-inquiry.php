<?php
/**
 * TravelEx Inquiry Form Processor
 * Secure form submission handler with validation, logging, and WhatsApp integration
 * Mobile-optimized with efficient redirects
 */

// Security: Suppress error display, log errors internally
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Reject non-POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

// ─── 1. INPUT VALIDATION & SANITIZATION ───────────────────────────────
$fullname = filter_var(trim($_POST["fullname"] ?? ""), FILTER_SANITIZE_STRING);
$phone    = filter_var(trim($_POST["phone"] ?? ""), FILTER_SANITIZE_STRING);
$package  = filter_var(trim($_POST["package"] ?? ""), FILTER_SANITIZE_STRING);
$comments = filter_var(trim($_POST["comments"] ?? ""), FILTER_SANITIZE_STRING);

// Validate required fields
$validation_errors = [];
if (empty($fullname) || strlen($fullname) < 3) {
    $validation_errors[] = "name";
}
if (empty($phone) || !preg_match('/^[\+]?[0-9]{10,15}$/', str_replace([' ', '-', '(', ')'], '', $phone))) {
    $validation_errors[] = "phone";
}
if (empty($package)) {
    $validation_errors[] = "package";
}

// Redirect on validation failure
if (!empty($validation_errors)) {
    header("Location: index.php?status=error#hero");
    exit;
}

// ─── 2. ENSURE UPLOADS DIRECTORY EXISTS ────────────────────────────────
$uploads_dir = "uploads";
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

$log_file = $uploads_dir . "/inquiries.txt";

// ─── 3. LOG INQUIRY TO FILE (FLAT-FILE STORAGE) ────────────────────────
$timestamp = date("Y-m-d H:i:s");
$ip_address = $_SERVER["REMOTE_ADDR"] ?? "unknown";

// Sanitize fields for file storage (prevent delimiter conflicts)
$fullname_safe = str_replace(["|", "\n", "\r"], " ", $fullname);
$phone_safe    = str_replace(["|", "\n", "\r"], " ", $phone);
$package_safe  = str_replace(["|", "\n", "\r"], " ", $package);
$comments_safe = str_replace(["|", "\n", "\r"], " ", $comments);

// CSV-like format for clean parsing
$log_entry = sprintf(
    "[%s] IP: %s | Name: %s | Phone: %s | Package: %s | Notes: %s\n",
    $timestamp,
    $ip_address,
    $fullname_safe,
    $phone_safe,
    $package_safe,
    !empty($comments_safe) ? $comments_safe : "None"
);

// Atomic write with file locking
file_put_contents($log_file, $log_entry, FILE_APPEND | LOCK_EX);

// ─── 4. BUILD WHATSAPP MESSAGE (MOBILE-OPTIMIZED) ──────────────────────
// Simplified format for better mobile readability
$whatsapp_text = sprintf(
    "Salam TravelEx! \n\nI want to inquire about: %s\n\nName: %s\nPhone: %s%s",
    $package,
    $fullname,
    $phone,
    !empty($comments) ? "\nRequest: " . $comments : ""
);

// URL encode for WhatsApp API
$whatsapp_link = "https://wa.me/923111444192?text=" . urlencode($whatsapp_text);

// ─── 5. MOBILE-FRIENDLY REDIRECT DECISION ─────────────────────────────
// Check if user is on mobile for optimized redirect
$user_agent = $_SERVER["HTTP_USER_AGENT"] ?? "";
$is_mobile = preg_match('/(mobile|android|iphone|ipad|tablet)/i', $user_agent);

// For mobile: redirect directly to WhatsApp
// For desktop: show thank-you page with manual fallback link
if ($is_mobile) {
    // Direct mobile redirect (faster UX)
    header("Location: " . $whatsapp_link, true, 302);
    exit;
} else {
    // Desktop: show thank-you page then redirect
    header("Location: thank-you.php?target=" . urlencode($whatsapp_link));
    exit;
}

?>