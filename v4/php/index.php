<?php
// Home della quarta versione: una discesa a tutto schermo nei cinque mondi (js/sabbia.js anima i passaggi).
// Senza JavaScript, o con meno movimento, è una sequenza di foto ferme con gli stessi testi.
require_once __DIR__ . '/funzioni.php';
require_once __DIR__ . '/header_footer.php';

$mostre = query('SELECT slug, titolo, sommario, collocazione, immagine, tema, speciale, data_fine FROM mostre ORDER BY ordine');
$eventi = query('SELECT id, titolo, descrizione, inizio, luogo, prezzo FROM eventi WHERE inizio >= NOW() ORDER BY inizio LIMIT 3');
$biglietti = query('SELECT nome, prezzo FROM tipi_biglietto ORDER BY prezzo DESC');
$oggi = stato_apertura_oggi();

briciole([]);
pagina_inizio('Mondi perduti, mostre e biglietti', 'Dinosauri, mitologia greca, era glaciale, Atlantide e cielo stellato: cinque mostre, una per piano. Prenota la visita al museo Kronos.', 'home', true);
?>
<div class="discesa">
    <div class="discesa-fondo" aria-hidden="true"><canvas></canvas></div>

    <section class="scena scena-apertura" aria-labelledby="titolo-home">
        <?= foto('img/home-museo.webp', 'max(100vw, 160vh)', true) ?>
        <div class="scena-testo">
            <h1 id="titolo-home">Il museo dei mondi perduti</h1>
            <div>
                <p>Cinque mondi scomparsi, o mai esistiti, uno per piano. Si parte dalle stelle e si scende fino al fondo del mare.</p>
                <p class="azioni">
                    <a class="bottone" href="visit.php#prenota">Prenota la visita</a>
                    <a href="#titolo-oggi">Orari e biglietti</a>
                </p>
            </div>
        </div>
    </section>

    <?php foreach ($mostre as $m): ?>
        <section class="scena tema-<?= e($m['tema']) ?>" aria-labelledby="scena-<?= e($m['slug']) ?>">
            <?= foto($m['immagine'], 'max(100vw, 160vh)') ?>
            <div class="scena-testo">
                <h2 id="scena-<?= e($m['slug']) ?>"><a href="mostra.php?m=<?= e($m['slug']) ?>"><?= e($m['titolo']) ?></a></h2>
                <div>
                    <p><?= e($m['sommario']) ?></p>
                    <p><?= e(piano($m['collocazione'])) ?><?= $m['speciale'] ? ', installazione speciale fino al ' . e(data_senza_giorno($m['data_fine'])) : '' ?></p>
                </div>
            </div>
        </section>
    <?php endforeach; ?>
</div>

<section class="contenitore oggi" aria-labelledby="titolo-oggi">
    <h2 id="titolo-oggi" tabindex="-1"><?= e($oggi) ?></h2>
    <div class="griglia-due">
        <div>
            <p class="introduzione">Un solo biglietto per tutte e cinque le mostre. Servono circa tre ore. Il lunedì il museo è chiuso, il venerdì resta aperto fino alle 22.</p>
            <p class="azioni">
                <a class="bottone" href="visit.php#prenota">Prenota la visita</a>
                <a href="visit.php">Come arrivare e accessibilità</a>
            </p>
        </div>
        <dl class="prezzi">
            <?php foreach ($biglietti as $b): ?>
                <div><dt><?= e($b['nome']) ?></dt><dd><?= e(prezzo($b['prezzo'])) ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<section class="contenitore" aria-labelledby="titolo-eventi">
    <h2 id="titolo-eventi">Prossimi eventi</h2>
    <?php if ($eventi): ?>
        <ul class="eventi">
            <?php foreach ($eventi as $ev): ?>
                <li class="evento">
                    <p class="evento-quando"><?= data_evento($ev['inizio']) ?></p>
                    <div>
                        <h3><a href="evento.php?id=<?= (int) $ev['id'] ?>"><?= e($ev['titolo']) ?></a></h3>
                        <p><?= e($ev['descrizione']) ?></p>
                        <p class="nota"><?= e($ev['luogo']) ?>, <?= e(prezzo($ev['prezzo'])) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
        <p><a href="esibizioni.php#eventi">Tutti gli eventi</a></p>
    <?php else: ?>
        <p class="introduzione">Non ci sono eventi in programma. <a href="#piede-news">Iscriviti alla newsletter</a> per sapere quando ne annunciamo di nuovi.</p>
    <?php endif; ?>
</section>
<?php pagina_fine();
