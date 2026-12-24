<?php
// Dichiarazione di accessibilità, collegata dal piè di pagina come indicano le linee guida AGID.
require_once __DIR__ . '/funzioni.php';
require_once __DIR__ . '/header_footer.php';

briciole([[null, 'Dichiarazione di accessibilità']]);
pagina_inizio('Dichiarazione di accessibilità', 'Come è fatto il sito del museo Kronos perché tutti possano usarlo e come segnalarci un problema di accessibilità.');
?>
<div class="contenitore">
    <div class="intestazione-pagina">
        <h1>Dichiarazione di accessibilità</h1>
        <p class="introduzione">Vogliamo che chiunque possa usare questo sito, con qualsiasi dispositivo. Lo progettiamo seguendo le <abbr title="Web Content Accessibility Guidelines" lang="en">WCAG</abbr> 2.2, livello AA.</p>
    </div>
    <div class="griglia-due">
        <section aria-labelledby="titolo-fatto">
            <h2 id="titolo-fatto">Che cosa abbiamo fatto</h2>
            <ul>
                <li>Tutto il sito si usa anche solo con la tastiera e l'elemento attivo è sempre evidenziato.</li>
                <li>Le pagine funzionano anche senza JavaScript.</li>
                <li>I testi hanno un contrasto di almeno 4,5 a 1, di giorno e in modalità notte.</li>
                <li>Il carattere distingue bene le lettere e le cifre simili, come I, l e 1.</li>
                <li>Le animazioni si spengono se nel tuo dispositivo hai chiesto meno movimento.</li>
                <li>I moduli spiegano ogni errore e come correggerlo.</li>
            </ul>
        </section>
        <section aria-labelledby="titolo-segnala">
            <h2 id="titolo-segnala">Segnala un problema</h2>
            <p>Se una pagina non funziona bene per te, scrivi a <a href="mailto:accessibilita@kronos-museo.it">accessibilita@kronos-museo.it</a>. Indica la pagina, che cosa volevi fare e, se ne usi, quali tecnologie assistive.</p>
            <p>Questa dichiarazione si basa su un'autovalutazione, fatta con strumenti automatici e controlli manuali. Non abbiamo ancora svolto prove con persone con disabilità.</p>
            <p>Cerchi informazioni sull'edificio? Leggi <a href="visit.php#titolo-accessibile">l'accessibilità del museo</a>.</p>
        </section>
    </div>
</div>
<?php pagina_fine();
