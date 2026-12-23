<?php
session_start();

// Display text safely
function escape(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

// Create one random token for each session
function csrfToken(): string
{
    $_SESSION['csrfToken'] ??= bin2hex(random_bytes(32));

    return $_SESSION['csrfToken'];
}

// Check the submitted token
function isValidToken(string $token): bool
{
    return hash_equals(csrfToken(), $token);
}

// Generate a new CAPTCHA question
function newCaptcha(): string
{
    $first = random_int(1, 9);
    $second = random_int(1, 9);

    $_SESSION['captchaAnswer'] = $first + $second;

    return "$first + $second";
}
