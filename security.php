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
