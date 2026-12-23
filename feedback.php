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

// Process submitted form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Check CSRF token
    if (!isValidToken((string) ($_POST['token'] ?? ''))) {
        http_response_code(403);
        exit('Invalid request. Please open the form again.');
    }

// Validate name
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Please enter a name (maximum 50 characters).';
    }

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }

    // Validate rating
    if ($rating === false || $rating === null) {
        $errors[] = 'Please enter a rating from 1 to 5.';
    }

    // Validate CAPTCHA
    if (!isCorrectCaptcha(trim((string) ($_POST['captcha'] ?? '')))) {
        $errors[] = 'Incorrect CAPTCHA answer.';
    }

    // Check if all validations passed
    $success = empty($errors);
}
?>
