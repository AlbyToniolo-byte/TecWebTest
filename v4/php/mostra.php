<?php
// Pagina di una singola mostra: mostra.php?m=<slug>
require_once __DIR__ . '/funzioni.php';
require_once __DIR__ . '/header_footer.php';

$slug = (string) ($_GET['m'] ?? '');
$mostra = query_riga('SELECT * FROM mostre WHERE slug = :s', ['s' => $slug]);

if (!$mostra) {
    http_response_code(404);
    pagina_inizio('Mostra non trovata', 'La mostra richiesta non esiste.', 'esibizioni');
    ?>
    <div class="pagina-stretta">
        <h1>Questa mostra non esiste</h1>
        <p>L'indirizzo potrebbe essere sbagliato o la mostra potrebbe essere stata chiusa. Trovi tutte le mostre aperte nella pagina <a href="esibizioni.php">Mostre ed eventi</a>.</p>
    </div>
    <?php
    pagina_fine();
    exit;
}

$id = $mostra['id'];
$sezioni = query('SELECT titolo, testo FROM sezioni_mostra WHERE mostra_id = :id ORDER BY ordine', ['id' => $id]);
$reperti = query('SELECT nome, datazione, descrizione FROM reperti WHERE mostra_id = :id ORDER BY ordine', ['id' => $id]);
$eventi = query('SELECT id, titolo, descrizione, inizio, durata_min, luogo, prezzo FROM eventi
                 WHERE mostra_id = :id AND inizio >= NOW() ORDER BY inizio', ['id' => $id]);
$prodotti = query('SELECT nome, prezzo FROM prodotti WHERE mostra_id = :id ORDER BY nome', ['id' => $id]);

// Il mondo successivo, un piano più sotto; dall'ultimo si risale al primo
$successiva = query_riga('SELECT slug, titolo, collocazione, immagine, tema FROM mostre WHERE ordine > :o ORDER BY ordine LIMIT 1', ['o' => $mostra['ordine']])
    ?: query_riga('SELECT slug, titolo, collocazione, immagine, tema FROM mostre ORDER BY ordine LIMIT 1');

// Una mostra può avere una foto solo per la sua pagina (<nome>-pagina.webp); altrimenti si usa quella dell'elenco.
$foto = preg_replace('/\.svg$/', '-pagina.webp', $mostra['immagine']);
if (!is_file(__DIR__ . '/../' . $foto)) {
    $foto = $mostra['immagine'];
}

briciole([['esibizioni.php', 'Mostre ed eventi'], [null, $mostra['titolo']]]);
pagina_inizio($mostra['titolo'], $mostra['sommario'] . ' Prenota la visita.', 'esibizioni', true, $foto);
?>
<header class="apertura tema-<?= e($mostra['tema']) ?>">
    <?= foto($foto, 'max(100vw, 160vh)', true) ?>
    <div class="scena-testo">
        <h1><?= e($mostra['titolo']) ?></h1>
        <p><?= e($mostra['sottotitolo']) ?></p>
    </div>
</header>

<div class="corpo-mostra contenitore">
    <dl class="dati-mostra">
        <div><dt>Dove</dt><dd><?= e($mostra['collocazione']) ?></dd></div>
        <div><dt>Ingresso</dt><dd>Incluso nel biglietto del museo</dd></div>
        <?php if ($mostra['speciale']): ?>
            <div><dt>Installazione speciale</dt><dd>Fino al <?= e(data_senza_giorno($mostra['data_fine'])) ?></dd></div>
        <?php endif; ?>
    </dl>
    <p class="introduzione"><?= e($mostra['introduzione']) ?></p>
    <?php if ($mostra['speciale']): ?>
        <p class="nota-speciale"><?= e($mostra['nota_speciale']) ?></p>
    <?php endif; ?>

    <div class="sezioni-mostra">
        <?php foreach ($sezioni as $s): ?>
            <section class="sezione-mostra">
                <h2><?= e($s['titolo']) ?></h2>
                <p><?= e($s['testo']) ?></p>
            </section>
        <?php endforeach; ?>
    </div>

    <?php if ($reperti): ?>
        <section aria-labelledby="titolo-reperti">
            <h2 id="titolo-reperti">Da non perdere</h2>
            <ul class="cartellini">
                <?php foreach ($reperti as $r): ?>
                    <li class="cartellino">
                        <h3><?= e($r['nome']) ?></h3>
                        <p class="cartellino-data"><?= e($r['datazione']) ?></p>
                        <p><?= e($r['descrizione']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if ($eventi): ?>
        <section aria-labelledby="titolo-eventi-mostra">
            <h2 id="titolo-eventi-mostra">Eventi in questa mostra</h2>
            <ul class="eventi">
                <?php foreach ($eventi as $ev): ?>
                    <li class="evento">
                        <p class="evento-quando"><?= data_evento($ev['inizio']) ?></p>
                        <div>
                            <h3><a href="evento.php?id=<?= (int) $ev['id'] ?>"><?= e($ev['titolo']) ?></a></h3>
                            <p><?= e($ev['descrizione']) ?></p>
                            <dl class="evento-dettagli">
                                <div><dt>Dove</dt><dd><?= e($ev['luogo']) ?></dd></div>
                                <div><dt>Durata</dt><dd><?= (int) $ev['durata_min'] ?> minuti</dd></div>
                                <div><dt>Costo</dt><dd><?= e(prezzo($ev['prezzo'])) ?></dd></div>
                            </dl>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    <?php endif; ?>

    <?php if ($prodotti): ?>
        <section aria-labelledby="titolo-shop-mostra">
            <h2 id="titolo-shop-mostra">Dallo shop</h2>
            <ul>
                <?php foreach ($prodotti as $p): ?>
                    <li><?= e($p['nome']) ?>, <?= e(prezzo($p['prezzo'])) ?></li>
                <?php endforeach; ?>
            </ul>
            <p><a href="shop.php?mostra=<?= e($mostra['slug']) ?>">Vedi i prodotti di questa mostra nello shop</a></p>
        </section>
    <?php endif; ?>

    <p class="azioni"><a class="bottone" href="visit.php#prenota">Prenota la visita</a></p>
</div>

<nav class="successiva tema-<?= e($successiva['tema']) ?>" aria-label="Prossima mostra">
    <?= foto($successiva['immagine'], 'max(100vw, 130vh)') ?>
    <div class="scena-testo">
        <p><?= e(piano($successiva['collocazione'])) ?></p>
        <p class="successiva-titolo"><a href="mostra.php?m=<?= e($successiva['slug']) ?>"><span class="visually-hidden">Prossima mostra: </span><?= e($successiva['titolo']) ?></a></p>
    </div>
</nav>
<?php pagina_fine();
