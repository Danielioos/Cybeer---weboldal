<?php
$pageTitle = 'Kapcsolat — CYBeer';
$recipient = getenv('CYBEER_CONTACT_EMAIL') ?: '';
$sent = false;
$error = '';
$name = '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim((string) ($_POST['name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));
    $honeypot = trim((string) ($_POST['website'] ?? ''));

    if ($honeypot !== '') {
        $error = 'Az üzenet nem küldhető el.';
    } elseif (
        $name === ''
        || mb_strlen($name) > 100
        || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || mb_strlen($email) > 254
        || $message === ''
        || mb_strlen($message) > 5000
    ) {
        $error = 'Ellenőrizd a mezőket. A név legfeljebb 100, az üzenet legfeljebb 5000 karakter lehet.';
    } elseif (!$recipient || !filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
        $error = 'A kapcsolatfelvételi űrlap még nincs konfigurálva. Írj nekünk közvetlenül az alább megadott címen.';
    } else {
        $subject = 'CYBeer weboldal — kapcsolatfelvétel';
        $body = "Név: {$name}\nE-mail: {$email}\n\nÜzenet:\n{$message}";
        $host = preg_replace('/[^a-z0-9.-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost') ?: 'localhost';
        $headers = "From: CYBeer weboldal <no-reply@{$host}>\r\n";
        $headers .= "Reply-To: {$email}\r\n";
        $headers .= 'Content-Type: text/plain; charset=UTF-8';

        $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

        if (mail($recipient, $encodedSubject, $body, $headers)) {
            $sent = true;
            $name = '';
            $email = '';
            $message = '';
        } else {
            $error = 'Az üzenet küldése most nem sikerült. Próbáld meg e-mailben.';
        }
    }
}

include __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero">
        <div class="wrap">
            <p class="eyebrow">03 / GET IN TOUCH</p>
            <h1>KAPCSOLÓDJ<span class="accent">.</span></h1>
            <p class="lead">
                Kérdésed, ötleted vagy csak beszélgetnél a CYBeer világáról? Írj nekünk.
            </p>
        </div>
    </section>

    <section class="section wrap contact-grid">
        <div class="contact-details">
            <p class="eyebrow">OPEN CHANNELS</p>
            <h2>Várjuk a <span class="accent">jeled.</span></h2>
            <p>Üzleti megkeresésekhez és általános kérdésekhez használd az e-mailt.</p>
            <a class="contact-email" href="mailto:hello@cybeer.hu">hello@cybeer.hu</a>
            <p class="mono">RESPONSE TIME: 1–2 BUSINESS DAYS</p>
            <div class="contact-note">
                <span class="accent">[INFO]</span><br>
                A kapcsolatfelvétel nem jelent megrendelést.
            </div>
        </div>

        <div class="form-panel">
            <p class="eyebrow">SEND A MESSAGE</p>

            <?php if ($sent): ?>
                <p class="form-alert success" role="status">
                    Köszönjük! Az üzenetedet elküldtük.
                </p>
            <?php elseif ($error): ?>
                <p class="form-alert" role="alert">
                    <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                </p>
            <?php endif; ?>

            <form method="post" action="contact.php" accept-charset="UTF-8">
                <label for="name">Név</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    maxlength="100"
                    autocomplete="name"
                    required
                    value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="email">E-mail cím</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    maxlength="254"
                    autocomplete="email"
                    required
                    value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>"
                >

                <label for="message">Üzenet</label>
                <textarea
                    id="message"
                    name="message"
                    rows="6"
                    maxlength="5000"
                    required
                ><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea>

                <div class="honeypot" aria-hidden="true">
                    <label for="website">Weboldal</label>
                    <input id="website" name="website" tabindex="-1" autocomplete="off">
                </div>

                <p class="form-privacy">
                    Az űrlap elküldésével hozzájárulsz, hogy a válaszadáshoz kezeljük a megadott adataidat.
                </p>
                <button class="button" type="submit">
                    ÜZENET KÜLDÉSE <span>↗</span>
                </button>
            </form>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
