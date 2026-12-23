<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

// Get form values
$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$ratingInput = trim((string) ($_POST['rating'] ?? ''));

$rating = filter_input(
    INPUT_POST,
    'rating',
    FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 5]]
);
