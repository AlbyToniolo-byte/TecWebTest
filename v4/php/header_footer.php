<?php
// Testata e piè di pagina della quarta versione. Lo stile è in css/stile.css, il comportamento in js/main.js.

const VOCI_MENU = [
    'esibizioni' => ['esibizioni.php', 'Mostre ed eventi'],
    'visit'      => ['visit.php', 'Visita'],
    'about'      => ['about.php', 'Chi siamo'],
    'support'    => ['support.php', 'Sostienici'],
    'shop'       => ['shop.php', 'Shop'],
];

// Sfera armillare del logo, la stessa della prima versione del sito.
// Usa il colore del testo, quindi segue ogni tema.
function marchio_sfera(int $lato = 40): string
{
    return '<svg class="marchio-sfera" viewBox="0 0 48 48" width="' . $lato . '" height="' . $lato . '" aria-hidden="true" focusable="false">'
        . '<g fill="none" stroke="currentColor" stroke-linecap="round">'
        . '<circle cx="24" cy="24" r="20" stroke-width="2.5"/>'
        . '<ellipse cx="24" cy="24" rx="23" ry="5" stroke-width="2"/>'
        . '<g transform="rotate(-35 24 24)">'
        . '<line x1="24" y1="1" x2="24" y2="47" stroke-width="1.5"/>'
        . '<g class="marchio-gira"><circle cx="24" cy="24" r="14" stroke-width="2"/>'
        . '<circle cx="33.9" cy="14.1" r="2.6" fill="currentColor" stroke="none"/></g>'
        . '</g>'
        . '<circle cx="24" cy="24" r="4" fill="currentColor" stroke="none"/>'
        . '</g></svg>';
}

/** Voce di menu: un link, tranne sulla pagina stessa, dove è solo il nome della pagina corrente. */
function voce(string $href, string $testo, bool $sezione = false): string
{
    return $href === basename($_SERVER['SCRIPT_NAME'])
        ? '<span aria-current="page">' . e($testo) . '</span>'
        : '<a href="' . e($href) . '"' . ($sezione ? ' aria-current="true"' : '') . '>' . e($testo) . '</a>';
}

/**
 * @param string      $titolo      parte specifica del <title>, con la parola chiave all'inizio
 * @param string      $descrizione meta description (accorciata a 145 caratteri)
 * @param string      $attiva      chiave di VOCI_MENU della sezione corrente
 * @param bool        $immersiva   la pagina si apre con una foto a tutto schermo: testata bianca, sopra la foto
 * @param string      $immagine    foto per l'anteprima nei social, relativa alla cartella della versione
 */
function pagina_inizio(string $titolo, string $descrizione, string $attiva = '', bool $immersiva = false, string $immagine = 'img/home-museo.webp'): void
{
    // Limiti del corso di SEO: 55 caratteri per il titolo, 145 per la descrizione
    $titoloPagina = mb_strlen($titolo) <= 40 ? $titolo . ' | Museo Kronos' : $titolo;
    $descrizione = mb_strimwidth($descrizione, 0, 145, '…');
    $base = url_base();
    // Indirizzo canonico: i filtri degli elenchi non creano pagine doppie, restano solo mostra (m) ed evento (id)
    $parametri = http_build_query(array_filter(array_intersect_key($_GET, ['m' => 1, 'id' => 1]), 'is_string'));
    $canonico = $base . 'php/' . basename($_SERVER['SCRIPT_NAME']) . ($parametri ? '?' . $parametri : '');
    ?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="it" xml:lang="it">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title><?= e($titoloPagina) ?></title>
    <meta name="description" content="<?= e($descrizione) ?>" />
    <link rel="canonical" href="<?= e($canonico) ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:locale" content="it_IT" />
    <meta property="og:site_name" content="Kronos, Museo dei Mondi Perduti" />
    <meta property="og:title" content="<?= e($titolo) ?>" />
    <meta property="og:description" content="<?= e($descrizione) ?>" />
    <meta property="og:url" content="<?= e($canonico) ?>" />
    <meta property="og:image" content="<?= e($base . preg_replace('/\.svg$/', '.webp', $immagine)) ?>" />
    <meta name="twitter:card" content="summary_large_image" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="anonymous" />
    <!-- Mona Sans solo per le cifre: text= scarica quei dieci segni e basta -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Mona+Sans:wdth,wght@75..125,400..700&amp;text=0123456789&amp;display=swap" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Hubot+Sans:wdth,wght@75..125,400..700&amp;display=swap" />
    <link rel="stylesheet" href="../css/stile.css" />
    <link rel="icon" href="../img/favicon.svg" type="image/svg+xml" />
    <!-- Prima del primo disegno: classe js e schema chiaro/scuro scelto (vedi js/avvio.js) -->
    <script src="../js/avvio.js"></script>
    <script src="../js/main.js" defer="defer"></script>
    <script src="../js/validation.js" defer="defer"></script>
<?php if (basename($_SERVER['SCRIPT_NAME']) === 'index.php'): ?>
    <script src="../js/sabbia.js" defer="defer"></script>
<?php endif; ?>
</head>
<body<?= $immersiva ? ' class="immersiva"' : '' ?>>
<a class="salta" href="#contenuto">Vai al contenuto</a>
<div class="fascia">
<header id="cima" class="testata">
    <?php $logo = marchio_sfera(34) . '<span translate="no">Kronos</span>'; ?>
    <?= basename($_SERVER['SCRIPT_NAME']) === 'index.php' ? '<p class="marchio">' . $logo . '</p>' : '<a class="marchio" href="index.php">' . $logo . '<span class="visually-hidden">, torna alla home</span></a>' ?>
    <!-- Menu nella testata; se non c'è spazio diventa un pannello a schermo intero (js/main.js) -->
    <nav id="menu" class="menu" aria-label="Principale">
        <ul>
            <?php
            // Ultima voce: l'accesso, oppure l'area personale per chi ha già fatto l'accesso
            $voci = VOCI_MENU + (utente() ? ['account' => ['account.php', 'Area personale']] : ['accedi' => ['accedi.php', 'Accedi']]);
            foreach ($voci as $chiave => [$href, $etichetta]): ?>
                <li><?= voce($href, $etichetta, $chiave === $attiva) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="menu-piede"><a class="bottone bottone-secondario" href="visit.php#prenota">Prenota la visita</a></p>
    </nav>
    <div class="testata-azioni">
        <button class="schema cambia-schema" type="button" aria-pressed="false" aria-label="Modalità notte" title="Modalità notte" data-cambia-schema="" hidden="hidden"><svg class="icona-schema" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5Z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linejoin="round"/></svg></button>
        <button class="menu-bottone" type="button" aria-expanded="false" aria-controls="menu" hidden="hidden">
            <span class="menu-icona" aria-hidden="true"></span>Menu
        </button>
    </div>
</header>
<?php stampa_briciole(); ?>
</div>
<main id="contenuto" tabindex="-1">
<?php
    $flash = leggi_flash();
    if ($flash): ?>
    <div class="avviso-conferma" role="status"><p><?= e($flash) ?></p></div>
<?php endif;
}

function pagina_fine(): void
{
    $orari = query('SELECT giorno, apertura, chiusura FROM orari ORDER BY giorno');
    ?>
</main>
<footer class="piede">
    <div class="piede-griglia">
        <p class="piede-motto">Kronos, Museo dei Mondi Perduti</p>
        <section aria-labelledby="piede-dove">
            <h2 id="piede-dove">Dove siamo</h2>
            <address><p>Piazza Crono 1</p><p><a href="mailto:info@kronos-museo.it">info@kronos-museo.it</a></p></address>
            <ul class="piede-link">
                <?php foreach (VOCI_MENU as [$href, $etichetta]): ?>
                    <li><?= voce($href, $etichetta) ?></li>
                <?php endforeach; ?>
            </ul>
            <ul class="piede-link">
                <li><?= voce('gestisci.php', 'Gestisci la prenotazione') ?></li>
                <li><?= voce('gestisci-tessera.php', 'Gestisci la tessera') ?></li>
                <li><?= voce('gestisci-evento.php', 'Gestisci un evento prenotato') ?></li>
                <li><?= utente() ? voce('account.php', 'Area personale') : voce('accedi.php', 'Accedi o registrati') ?></li>
            </ul>
        </section>
        <section aria-labelledby="piede-orari">
            <h2 id="piede-orari">Orari</h2>
            <dl class="orari-brevi">
                <?php foreach ($orari as $o): ?>
                    <div>
                        <dt><?= e(ucfirst(GIORNI[$o['giorno']])) ?></dt>
                        <dd><?= $o['apertura'] ? e(ora($o['apertura']) . '–' . ora($o['chiusura'])) : 'Chiuso' ?></dd>
                    </div>
                <?php endforeach; ?>
            </dl>
        </section>
        <section aria-labelledby="piede-news">
            <h2 id="piede-news">Newsletter</h2>
            <p>Una mail al mese con le nuove mostre e gli eventi.</p>
            <form class="form-newsletter" action="newsletter.php" method="post" novalidate="novalidate" data-valida="">
                <?= campo_csrf() ?>
                <input type="hidden" name="torna" value="<?= e(basename($_SERVER['REQUEST_URI'] ?? 'index.php')) ?>" />
                <label for="news-email">Indirizzo email</label>
                <div class="riga-campo">
                    <input type="email" spellcheck="false" id="news-email" name="email" autocomplete="email" placeholder="nome@esempio.it" required="required" aria-required="true" aria-describedby="news-email-errore" />
                    <button class="bottone" type="submit">Iscriviti</button>
                </div>
                <p class="errore" id="news-email-errore" hidden="hidden"></p>
            </form>
            <p class="piede-annulla">Non vuoi più riceverla? <?= voce('disiscrizione.php', 'Annulla l\'iscrizione') ?></p>
        </section>
    </div>
    <div class="piede-fondo">
        <?= voce('accessibilita.php', 'Dichiarazione di accessibilità') ?>
        <a class="bottone bottone-secondario torna-su" href="#cima">Torna in cima</a>
    </div>
</footer>
</body>
</html>
<?php
}

// Pagina d'errore quando il database non risponde.
function pagina_errore_db(Throwable $e): never
{
    http_response_code(503);
    error_log('Kronos DB: ' . $e->getMessage());
    echo '<!DOCTYPE html><html xmlns="http://www.w3.org/1999/xhtml" lang="it" xml:lang="it"><head><meta charset="utf-8" /><meta name="viewport" content="width=device-width, initial-scale=1" />'
        . '<title>Servizio non disponibile | Kronos</title><link rel="stylesheet" href="../css/stile.css" /></head>'
        . '<body><main class="pagina-stretta"><h1>Il sito non riesce a leggere i dati</h1>'
        . '<p>Il database non risponde. Controlla che PostgreSQL sia avviato e che php/config.php contenga le credenziali corrette, poi ricarica la pagina.</p>'
        . '</main></body></html>';
    exit;
}

set_exception_handler(function (Throwable $e) {
    if ($e instanceof PDOException) {
        pagina_errore_db($e);
    }
    http_response_code(500);
    error_log('Kronos: ' . $e);
    // copia in un file temporaneo, fuori dalle cartelle del sito: il server di sviluppo può non avere un log
    error_log(date('c') . ' ' . ($_SERVER['REQUEST_METHOD'] ?? '') . ' ' . ($_SERVER['REQUEST_URI'] ?? '') . "\n" . $e . "\n\n", 3,
        sys_get_temp_dir() . '/kronos-errori.log');
    echo '<p>Si è verificato un errore. Ricarica la pagina tra qualche istante.</p>';
});
