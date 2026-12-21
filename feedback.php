<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$ratingInput = trim((string) ($_POST['rating'] ?? ''));
$rating = filter_var($ratingInput, FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['token'] ?? '');

    if (!isValidToken($token)) {
        http_response_code(403);
        exit('Permintaan tidak sah. Token keselamatan tidak sah.');
    }

    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Isi nama (tidak melebihi 50 aksara).';
    }

    if ($email === '' || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        $errors[] = 'Masukkan alamat e-mel yang sah.';
    }

    if ($rating === false) {
        $errors[] = 'Beri penilaian nombor bulat dari 1 hingga 5.';
    }

    if (!isCorrectCaptcha(trim((string) ($_POST['captcha'] ?? '')))) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    $success = ($errors === []);
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Borang Maklum Balas Selamat</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 620px; margin: 40px auto; padding: 0 18px; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input { box-sizing: border-box; width: 100%; padding: 9px; margin-top: 5px; }
        button { margin-top: 18px; padding: 10px 18px; cursor: pointer; }
        .error { color: #b00020; }
        .success { color: #08752c; }
    </style>
</head>
<body>
<h1>Borang Maklum Balas Kursus</h1>

<?php if ($success): ?>
    <p class="success">
        Terima kasih, <?= escape($name) ?>.
        E-mel: <?= escape($email) ?>.
        Penilaian anda: <?= (int) $rating ?>.
    </p>
<?php else: ?>
    <?php foreach ($errors as $error): ?>
        <p class="error"><?= escape($error) ?></p>
    <?php endforeach; ?>

    <form method="post" action="">
        <input type="hidden" name="token" value="<?= escape(csrfToken()) ?>">

        <label for="name">Nama</label>
        <input id="name" name="name" value="<?= escape($name) ?>">

        <label for="email">E-mel</label>
        <input id="email" name="email" type="text" value="<?= escape($email) ?>">

        <label for="rating">Penilaian (1–5)</label>
        <input id="rating" name="rating" inputmode="numeric" value="<?= escape($ratingInput) ?>" required>

        <label for="captcha">Berapakah <?= escape(newCaptcha()) ?>?</label>
        <input id="captcha" name="captcha" inputmode="numeric" required>

        <button type="submit">Hantar</button>
    </form>
<?php endif; ?>
</body>
</html>
