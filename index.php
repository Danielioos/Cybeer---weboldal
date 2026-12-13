<?php
$pageTitle = 'Főoldal - CYBeer';
include __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="home-hero">
        <div class="wrap hero-content">
            <p class="eyebrow">CRAFT / CODE / CULTURE</p>
            <h1>CODE YOUR<br><span class="accent">BEER.</span></h1>
            <p class="hero-slogan">404 - STRESS NOT FOUND</p>
            <a href="beers.php" class="button hero-button">SÖREINK FELFEDEZÉSE <span>↗</span></a>
            <span class="hero-coordinate mono">// DISCONNECT FROM THE DAILY ROUTINE</span>
        </div>
        <div class="hero-art" aria-hidden="true"><div class="hero-ring"></div><div class="hero-can"><span>CYB</span><b>01</b></div><span class="matrix-code code-one">01001001<br>10110100<br>00101011</span><span class="matrix-code code-two">BREW<br>BUILD<br>REPEAT</span></div>
    </section>

    <section class="home-about wrap">
        <div><p class="eyebrow">// WELCOME TO THE SYSTEM</p><h2>ÜDVÖZÖLET A<br>CYBEER <span class="accent">VILÁGBAN!</span></h2></div>
        <div class="home-about-copy"><p>HIBÁK NÉLKÜL, AHOL A MÉG A SÖR SEM FAGY BE.</p><p>A kódolás világa találkozik a craft sörök karakterével. Zárd le a laptopot, lépj ki a rutinból, és kapcsolódj vissza a valódi pillanatokhoz.</p><a class="text-link" href="brewery.php">ISMERD MEG A FŐZDÉNKET <span>→</span></a></div>
    </section>

    <section class="home-featured">
        <div class="wrap">
            <div class="section-heading"><div><p class="eyebrow">// SELECTED BUILDS</p><h2>KIEMELT <span class="accent">SÖREINK</span></h2></div><a class="text-link" href="beers.php">TELJES KATALÓGUS <span>→</span></a></div>
            <div class="beer-container">
                <article class="beer-card home-beer"><div class="home-can can-amber"><span>PY</span><b>01</b></div><p class="tag">// SESSION ALE</p><h3>PYTHON</h3><p class="beer-style">Pale Ale</p><p class="beer-description">Könnyed és friss karakter.</p><a href="beers.php" aria-label="Python Pale Ale részletei">MEGNÉZEM <span>↗</span></a></article>
                <article class="beer-card home-beer"><div class="home-can can-green"><span>C++</span><b>02</b></div><p class="tag">// HOP OVERDRIVE</p><h3>C++</h3><p class="beer-style">Double IPA</p><p class="beer-description">Erőteljes komlós ízvilág.</p><a href="beers.php" aria-label="C++ Double IPA részletei">MEGNÉZEM <span>↗</span></a></article>
                <article class="beer-card home-beer"><div class="home-can can-violet"><span>JV</span><b>03</b></div><p class="tag">// DARK MODE</p><h3>JAVA</h3><p class="beer-style">Stout</p><p class="beer-description">Sötét és karakteres.</p><a href="beers.php" aria-label="Java Stout részletei">MEGNÉZEM <span>↗</span></a></article>
            </div>
            <p class="home-disclaimer">Márkakoncepció és tájékoztató termékbemutató. Vásárlás és rendelés nem érhető el. Fogyassz felelősen, kizárólag 18 éven felül.</p>
        </div>
    </section>

    <section class="home-cta wrap"><p class="eyebrow">END OF SESSION</p><h2>A nap végén<br><span class="accent">lépj vissza a valóságba.</span></h2><a href="brewery.php" class="text-link">A CYBEER TÖRTÉNETE <span>→</span></a></section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
