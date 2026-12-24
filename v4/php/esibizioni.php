<?php
require_once __DIR__ . '/funzioni.php';
require_once __DIR__ . '/header_footer.php';

$mostre = query('SELECT slug, titolo, sottotitolo, sommario, collocazione, immagine, tema, speciale, data_fine
                 FROM mostre ORDER BY ordine');

// Filtro eventi per mostra (?mostra=<slug>), accetta solo valori esistenti
$filtro = (string) ($_GET['mostra'] ?? '');
$slugValidi = array_column($mostre, 'titolo', 'slug');
if (!isset($slugValidi[$filtro])) {
    $filtro = '';
}

// rimasti: capienza meno i posti già prenotati online
$sql = 'SELECT e.id, e.titolo, e.descrizione, e.inizio, e.durata_min, e.luogo, e.prezzo, e.posti,
               e.posti - COALESCE((SELECT SUM(pe.posti) FROM prenotazioni_eventi pe WHERE pe.evento_id = e.id), 0) AS rimasti, m.titolo AS mostra, m.slug
        FROM eventi e LEFT JOIN mostre m ON m.id = e.mostra_id
        WHERE e.inizio >= NOW()' . ($filtro ? ' AND m.slug = :s' : '') . '
        ORDER BY e.inizio';
$eventi = query($sql, $filtro ? ['s' => $filtro] : []);

briciole([[null, 'Mostre ed eventi']]);
pagina_inizio('Mostre ed eventi', 'Dinosauri, mitologia greca, era glaciale, Atlantide e cielo: scopri le cinque mostre e prenota visite guidate e laboratori.', 'esibizioni');
?>
<div class="contenitore">
    <div class="intestazione-pagina">
        <h1>Mostre ed eventi</h1>
        <p class="introduzione">Cinque mostre, una per piano, nell'ordine della visita: si parte dal cielo, in terrazza, e si scende fino al fondale di Atlantide, sotto il livello della strada.</p>
    </div>

    <ul class="mondi">
        <?php foreach ($mostre as $m): ?>
            <li class="mondo tema-<?= e($m['tema']) ?>">
                <h2><a href="mostra.php?m=<?= e($m['slug']) ?>"><?= e($m['titolo']) ?></a></h2>
                <div class="mondo-foto"><?= foto($m['immagine'], '(max-width: 48rem) 100vw, 60vw') ?></div>
                <p><?= e($m['sommario']) ?></p>
                <p class="nota"><?= e($m['collocazione']) ?><?= $m['speciale'] ? '. Installazione speciale fino al ' . e(data_senza_giorno($m['data_fine'])) : '' ?></p>
            </li>
        <?php endforeach; ?>
    </ul>

    <section id="eventi" aria-labelledby="titolo-calendario">
        <h2 id="titolo-calendario">Calendario degli eventi</h2>
        <form class="filtro" action="esibizioni.php#eventi" method="get">
            <div class="campo">
                <label for="filtro-mostra">Mostra</label>
                <select id="filtro-mostra" name="mostra">
                    <option value="">Tutte le mostre</option>
                    <?php foreach ($slugValidi as $s => $titolo): ?>
                        <option value="<?= e($s) ?>"<?= $s === $filtro ? ' selected="selected"' : '' ?>><?= e($titolo) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button class="bottone" type="submit">Mostra gli eventi</button>
        </form>

        <p><?= count($eventi) === 1 ? '1 evento in programma' : count($eventi) . ' eventi in programma' ?><?= $filtro ? ' per ' . e($slugValidi[$filtro]) : '' ?>.</p>

        <?php if ($eventi): ?>
            <ul class="eventi">
                <?php foreach ($eventi as $ev): ?>
                    <li class="evento">
                        <p class="evento-quando"><?= data_evento($ev['inizio']) ?></p>
                        <div>
                            <h3><a href="evento.php?id=<?= (int) $ev['id'] ?>"><?= e($ev['titolo']) ?></a></h3>
                            <p><?= e($ev['descrizione']) ?></p>
                            <dl class="evento-dettagli">
                                <div><dt>Mostra</dt><dd><?= $ev['slug'] ? '<a href="mostra.php?m=' . e($ev['slug']) . '">' . e($ev['mostra']) . '</a>' : 'Tutto il museo' ?></dd></div>
                                <div><dt>Dove</dt><dd><?= e($ev['luogo']) ?></dd></div>
                                <div><dt>Durata</dt><dd><?= (int) $ev['durata_min'] ?> minuti</dd></div>
                                <div><dt>Costo</dt><dd><?= e(prezzo($ev['prezzo'])) ?></dd></div>
                                <div><dt>Posti liberi</dt><dd><?= max(0, (int) $ev['rimasti']) ?> su <?= (int) $ev['posti'] ?></dd></div>
                            </dl>
                            <p class="evento-prenota">
                                <?php if ((int) $ev['rimasti'] > 0): ?>
                                    <a href="evento.php?id=<?= (int) $ev['id'] ?>#prenota">Prenota<span class="visually-hidden"> «<?= e($ev['titolo']) ?>»</span></a>
                                <?php else: ?>
                                    <strong>Posti esauriti</strong>
                                <?php endif; ?>
                            </p>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <?php if ($filtro): ?>
                <p>Per questa mostra non ci sono eventi in programma. <a href="esibizioni.php#eventi">Vedi gli eventi di tutte le mostre</a>.</p>
            <?php else: ?>
                <p><a href="#piede-news">Iscriviti alla newsletter</a> per sapere quando ne annunciamo di nuovi.</p>
            <?php endif; ?>
        <?php endif; ?>
        <p>Gli eventi si prenotano online dalla pagina di ciascuno, oppure in biglietteria. Hai già prenotato? <a href="gestisci-evento.php">Modifica o cancella la prenotazione</a>.</p>
    </section>
</div>
<?php pagina_fine();
