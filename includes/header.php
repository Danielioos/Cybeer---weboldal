<?php
$pageTitle = $pageTitle ?? 'CYBeer — Kilépés a kódból. Belépés a valóságba.';
$currentPage = basename($_SERVER['PHP_SELF'] ?? '');
function navLink(string $file, string $label, string $currentPage): string {
    $active = $currentPage === $file ? ' aria-current="page"' : '';
    return '<a href="' . htmlspecialchars($file, ENT_QUOTES, 'UTF-8') . '"' . $active . '>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</a>';
}
?>
<!doctype html>
<html lang="hu">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0d0a">
    <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<a class="skip-link" href="#main">Ugrás a tartalomhoz</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="index.php" aria-label="CYBeer — főoldal"><span class="brand-mark">CY<span>B</span></span><span class="brand-caption">CRAFT / CODE / CULTURE</span></a>
        <nav class="main-nav" aria-label="Fő navigáció">
            <?= navLink('index.php', 'Főoldal', $currentPage) ?>
            <?= navLink('beers.php', 'Söreink', $currentPage) ?>
            <?= navLink('brewery.php', 'A főzdénk', $currentPage) ?>
            <?= navLink('contact.php', 'Kapcsolat', $currentPage) ?>
        </nav>
        <span class="header-status"><i></i> SYSTEM BREWING</span>
    </div>
</header>
