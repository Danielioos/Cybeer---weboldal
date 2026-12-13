<?php
$pageTitle = 'Söreink — CYBeer';
include __DIR__ . '/includes/header.php';
?>

<main id="main">
    <section class="page-hero beer-hero">
        <div class="wrap">
            <p class="eyebrow">01 / OUR BUILDS</p>
            <h1>SÖREINK<span class="accent">.</span></h1>
            <p class="lead">
                Minden recept egy új build. Ismerd meg a CYBeer virtuális sörpolcát.
            </p>
            <p class="notice">
                Tájékoztató kínálat · Vásárlás és rendelés ezen az oldalon nem érhető el.
            </p>
        </div>
    </section>

    <section class="section wrap">
        <div class="section-heading">
            <div>
                <p class="eyebrow">A KATALÓGUS</p>
                <h2>Válassz egy <span class="accent">verziót.</span></h2>
            </div>
            <span class="mono">RELEASES: 04</span>
        </div>

        <div class="beer-grid">
            <article class="beer-card">
                <div class="can can-amber">
                    <span>CYB</span>
                    <b>01</b>
                </div>
                <div class="beer-info">
                    <p class="tag">// SESSION ALE</p>
                    <h3>Python Pale Ale</h3>
                    <p>Friss citrusosság és tiszta, könnyed lecsengés. A kezdő sor, ami rögtön jól fut.</p>
                    <dl>
                        <div>
                            <dt>STÍLUS</dt>
                            <dd>Pale Ale</dd>
                        </div>
                        <div>
                            <dt>ABV</dt>
                            <dd>5,2%</dd>
                        </div>
                        <div>
                            <dt>IBU</dt>
                            <dd>35</dd>
                        </div>
                    </dl>
                </div>
            </article>

            <article class="beer-card">
                <div class="can can-green">
                    <span>CYB</span>
                    <b>02</b>
                </div>
                <div class="beer-info">
                    <p class="tag">// HOP OVERDRIVE</p>
                    <h3>C++ Double IPA</h3>
                    <p>Határozott komló, trópusi aromák és hosszú, gyantás lecsengés. Intenzív, mégis kiegyensúlyozott.</p>
                    <dl>
                        <div>
                            <dt>STÍLUS</dt>
                            <dd>Double IPA</dd>
                        </div>
                        <div>
                            <dt>ABV</dt>
                            <dd>7,4%</dd>
                        </div>
                        <div>
                            <dt>IBU</dt>
                            <dd>65</dd>
                        </div>
                    </dl>
                </div>
            </article>

            <article class="beer-card">
                <div class="can can-violet">
                    <span>CYB</span>
                    <b>03</b>
                </div>
                <div class="beer-info">
                    <p class="tag">// DARK MODE</p>
                    <h3>Java Stout</h3>
                    <p>Pörkölt maláta, kávés és étcsokoládés jegyek. Selymes, sötét mód az estéhez.</p>
                    <dl>
                        <div>
                            <dt>STÍLUS</dt>
                            <dd>Stout</dd>
                        </div>
                        <div>
                            <dt>ABV</dt>
                            <dd>6,1%</dd>
                        </div>
                        <div>
                            <dt>IBU</dt>
                            <dd>30</dd>
                        </div>
                    </dl>
                </div>
            </article>

            <article class="beer-card">
                <div class="can can-blue">
                    <span>CYB</span>
                    <b>04</b>
                </div>
                <div class="beer-info">
                    <p class="tag">// CLEAN COMPILE</p>
                    <h3>Ruby Red Lager</h3>
                    <p>Letisztult lager vöröses árnyalattal, finom karamellességgel és ropogós lecsengéssel.</p>
                    <dl>
                        <div>
                            <dt>STÍLUS</dt>
                            <dd>Red Lager</dd>
                        </div>
                        <div>
                            <dt>ABV</dt>
                            <dd>4,8%</dd>
                        </div>
                        <div>
                            <dt>IBU</dt>
                            <dd>24</dd>
                        </div>
                    </dl>
                </div>
            </article>
        </div>

        <p class="disclaimer">
            Alkoholtartalmú ital
            fogyasztása kizárólag nagykorúaknak ajánlott. Fogyassz felelősen.
        </p>
    </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
