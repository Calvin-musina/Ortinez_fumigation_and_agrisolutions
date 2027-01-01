<?php
// Safely print text from users or the database (blocks malicious code)
function e($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Turn 0712345678 or +254712345678 into 254712345678 (the format M-Pesa needs later)
function normalize_phone($phone) {
    $phone = preg_replace('/\D/', '', $phone);        // keep digits only
    if (strpos($phone, '0') === 0) {
        $phone = '254' . substr($phone, 1);
    } elseif (strpos($phone, '7') === 0 || strpos($phone, '1') === 0) {
        $phone = '254' . $phone;
    }
    return $phone;
}

function is_valid_phone($phone) {
    return preg_match('/^254[17]\d{8}$/', $phone) === 1;
}
// Coloured label for a booking status
function status_badge($status) {
    return '<span class="badge badge-' . e($status) . '">' . e(ucfirst($status)) . '</span>';
}
// Show a price nicely, or a message if none was set
function format_price($price) {
    if ($price === null) {
        return 'Contact us for price';
    }
    $p = (float) $price;
    $decimals = ($p == floor($p)) ? 0 : 2;
    return 'KES ' . number_format($p, $decimals);
}