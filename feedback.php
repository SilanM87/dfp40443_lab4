<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;
$name = '';
$email = '';
$rating = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) filter_input(INPUT_POST, 'token');
    if (!isValidToken($token)) {
        http_response_code(403);
        exit('Permintaan tidak sah.');
    }

    $name = trim((string) filter_input(INPUT_POST, 'name'));
    $email = trim((string) filter_input(INPUT_POST, 'email'));
    $captcha = trim((string) filter_input(INPUT_POST, 'captcha'));

    $validRating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 5],
    ]);
    if ($validRating !== false && $validRating !== null) {
        $rating = (string) $validRating;
    }

    if ($name === '') {
        $errors[] = 'Sila isi nama.';
    } elseif (mb_strlen($name) > 50) {
        $errors[] = 'Nama tidak boleh melebihi 50 aksara.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Sila isi alamat e-mel yang sah.';
    }

    if (!is_int($validRating)) {
        $errors[] = 'Penilaian mesti nombor bulat dari 1 hingga 5.';
    }

    if (!isCorrectCaptcha($captcha)) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    $success = ($errors === []);
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <title>Maklum Balas Kursus</title>
</head>
<body>
    <h1>Maklum Balas Kursus</h1>

    <?php if ($success): ?>
        <p>Terima kasih, <?= escape($name) ?> (<?= escape($email) ?>). Penilaian anda: <?= escape($rating) ?>/5.</p>
    <?php else: ?>
        <?php foreach ($errors as $error): ?>
            <p style="color: red"><?= escape($error) ?></p>
        <?php endforeach; ?>

        <form method="post" action="feedback.php">
            <input type="hidden" name="token" value="<?= escape(csrfToken()) ?>">
            <p>Nama: <input type="text" name="name" value="<?= escape($name) ?>"></p>
            <p>E-mel: <input type="text" name="email" value="<?= escape($email) ?>"></p>
            <p>Penilaian (1-5): <input type="text" name="rating" value="<?= escape($rating) ?>"></p>
            <p>Berapakah <?= escape(newCaptcha()) ?>? <input type="text" name="captcha"></p>
            <button type="submit">Hantar</button>
        </form>
    <?php endif; ?>
</body>
</html>
