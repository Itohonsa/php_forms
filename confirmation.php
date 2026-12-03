<?php
if (!isset($_POST['submit']) && !isset($_POST['feedback_submit'])) {
    header('Location: main.php');
    exit;
}

$name = $_POST['full_name'] ?? '';
$address = $_POST['address'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$course = $_POST['course'] ?? '';
$time = $_POST['submitted_at'] ?? '';
$comments = $_POST['comments'] ?? '';
$sendingFeedback = isset($_POST['feedback_submit']);

$errors = [];
if ($name == '') $errors[] = 'Enter your name.';
if ($address == '') $errors[] = 'Enter your address.';
if (!preg_match('/^[a-zA-Z0-9+_.-]+@[a-zA-Z0-9.-]+$/', $email)) $errors[] = 'Enter a valid email address.';
if ($phone == '') $errors[] = 'Enter your mobile number.';
if ($course == '') $errors[] = 'Choose a course.';
if ($sendingFeedback && strlen($comments) < 5) $errors[] = 'Please write at least 5 characters in the comments box.';

function safe($text) {
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Check your entries</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<main class="page-shell">
    <?php if ($errors): ?>
        <h1>Please check your entries</h1>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= safe($error) ?></li>
            <?php endforeach; ?>
        </ul>
        <p><a href="main.php">Back to the form</a></p>
    <?php elseif ($sendingFeedback): ?>
        <h1>Thank you</h1>
        <p>Your sign-up and comments have been received.</p>
        <p><strong>Comments:</strong> <?= nl2br(safe($comments)) ?></p>
        <button class="btn"><a href="main.php">Go back?</a></button>
    <?php else: ?>
        <h1>Check your entries</h1>
        <p>Please check that everything is correct.</p>
        <p><strong>Name:</strong> <?= safe($name) ?></p>
        <p><strong>Address:</strong> <?= nl2br(safe($address)) ?></p>
        <p><strong>Email:</strong> <?= safe($email) ?></p>
        <p><strong>Mobile:</strong> <?= safe($phone) ?></p>
        <p><strong>Course:</strong> <?= safe($course) ?></p>

        <form action="confirmation.php" method="post">
            <input type="hidden" name="full_name" value="<?= safe($name) ?>">
            <input type="hidden" name="address" value="<?= safe($address) ?>">
            <input type="hidden" name="email" value="<?= safe($email) ?>">
            <input type="hidden" name="phone" value="<?= safe($phone) ?>">
            <input type="hidden" name="course" value="<?= safe($course) ?>">
            <input type="hidden" name="submitted_at" value="<?= safe($time) ?>">
            <label for="comments">How easy was it to complete the form and sign up?</label>
            <textarea id="comments" name="comments" rows="4" minlength="5" required></textarea>
            <br>
            <button type="submit" name="feedback_submit">Send comments</button>
        </form>
    <?php endif; ?>
</main>
</body>
</html>
