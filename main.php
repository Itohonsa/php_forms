<?php
$submittedAt = date('Y-m-d H:i:s');
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Computing course sign-up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>
<body>
<main class="page-shell">
    <div class="form-page">
        <h1>Computing course sign-up</h1>
        <p class="intro">Enter your details and choose the course that suits you.</p>

        <form action="confirmation.php" method="post">
            <input type="hidden" name="submitted_at" value="<?= htmlspecialchars($submittedAt, ENT_QUOTES, 'UTF-8') ?>">

            <h2 class="section-title">Your details</h2>
            <div class="field-group">
                <label for="full_name" class="form-label">Full name</label>
                <input id="full_name" name="full_name" class="form-control" type="text" autocomplete="name" maxlength="120" required>
            </div>
            <div class="field-group">
                <label for="address" class="form-label">Address</label>
                <textarea id="address" name="address" class="form-control" rows="2" autocomplete="street-address" maxlength="300" required></textarea>
            </div>
            <div class="field-row">
                <div class="field-group">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" name="email" class="form-control" type="email" autocomplete="email" maxlength="254" required>
                </div>
                <div class="field-group">
                    <label for="phone" class="form-label">Mobile telephone number</label>
                    <input id="phone" name="phone" class="form-control" type="tel" autocomplete="tel" pattern="[0-9+() .-]{7,24}" title="Enter 7 to 24 digits, spaces, or common phone symbols." required>
                </div>
            </div>

            <fieldset class="course-group">
                <legend class="section-title">Choose a computing course</legend>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="course" id="beginner" value="Beginner" required>
                    <label class="form-check-label" for="beginner">Beginner</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="course" id="intermediate" value="Intermediate">
                    <label class="form-check-label" for="intermediate">Intermediate</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="course" id="advanced" value="Advanced">
                    <label class="form-check-label" for="advanced">Advanced</label>
                </div>
            </fieldset>
        
            <button class="btn btn-primary" type="submit" name="submit">Review your details</button>
        </form>
    </div>
</main>
</body>
</html>
