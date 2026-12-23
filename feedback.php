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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Feedback Form</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f2f4f7;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 450px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h1 {
            text-align: center;
            color: #243b55;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input {
            box-sizing: border-box;
            width: 100%;
            padding: 10px;
            margin-top: 5px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #243b55;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            color: red;
        }

        .success {
            color: green;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>Course Feedback Form</h1>

    <?php if ($success): ?>

        <p class="success">
            Thank you, <?= escape($name) ?>!
        </p>

        <p>Your email: <?= escape($email) ?></p>
        <p>Your rating: <?= escape((string) $rating) ?></p>

    <?php else: ?>

        <?php foreach ($errors as $error): ?>
            <p class="error"><?= escape($error) ?></p>
        <?php endforeach; ?>

        <form method="post" action="feedback.php">

            <input
                type="hidden"
                name="token"
                value="<?= escape(csrfToken()) ?>"
            >

            <label for="name">Name:</label>
            <input
                type="text"
                id="name"
                name="name"
                maxlength="100"
                value="<?= escape($name) ?>"
                required
            >

            <label for="email">Email:</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= escape($email) ?>"
                required
            >

            <label for="rating">Rating (1-5):</label>
            <input
                type="number"
                id="rating"
                name="rating"
                min="1"
                max="5"
                step="1"
                value="<?= escape($ratingInput) ?>"
                required
            >

            <label for="captcha">
                Solve this: <?= escape(newCaptcha()) ?>
            </label>

            <input
                type="number"
                id="captcha"
                name="captcha"
                required
            >

            <button type="submit">Submit Feedback</button>

        </form>

    <?php endif; ?>

</div>
</body>
</html>