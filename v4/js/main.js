// Kronos, quarta versione: comportamenti di pagina. Il sito funziona anche senza JavaScript;
// qui si aggiungono il menu compatto, la modalità notte e il totale dei biglietti.
// Gli stati passano per classi e attributi; l'aspetto è in css/stile.css.

document.addEventListener('DOMContentLoaded', () => {
    menuNellaTestata();
    modalitaNotte();
    totaleBiglietti();
});

// Lo schema segue il sistema finché non si sceglie; la scelta resta in questo browser (js/avvio.js la rilegge).
function modalitaNotte() {
    const radice = document.documentElement;
    const bottone = document.querySelector('[data-cambia-schema]');
    const sistema = window.matchMedia('(prefers-color-scheme: dark)');
    if (!bottone) return;

    const scuro = () => (radice.dataset.schema ? radice.dataset.schema === 'scuro' : sistema.matches);
    const aggiorna = () => bottone.setAttribute('aria-pressed', String(scuro()));

    bottone.hidden = false;
    bottone.addEventListener('click', () => {
        radice.dataset.schema = scuro() ? 'chiaro' : 'scuro';
        try { localStorage.setItem('kronos-schema', radice.dataset.schema); } catch { /* vale solo per questa pagina */ }
        aggiorna();
    });
    sistema.addEventListener('change', aggiorna);
    aggiorna();
}

// Dopo il caricamento, così il salto all'ancora dell'URL (#prenota) non sposta il focus altrove
window.addEventListener('load', () => focusIniziale());

// Prenotazione: aggiorna il totale mentre si scelgono le quantità.
function totaleBiglietti() {
    const form = document.querySelector('[data-totale-biglietti]');
    if (!form) return;

    const uscita = form.querySelector('[data-totale]');
    const campi = form.querySelectorAll('input[data-prezzo]');
    // come prezzo() in PHP: niente ",00" per le cifre tonde
    const euro = (n) => new Intl.NumberFormat('it-IT', { style: 'currency', currency: 'EUR',
        minimumFractionDigits: Number.isInteger(n) ? 0 : 2, maximumFractionDigits: 2 }).format(n);

    // Riavvia l'animazione "battito" del totale (classe in css/stile.css)
    const batti = () => {
        uscita.classList.remove('aggiornato');
        void uscita.offsetWidth;
        uscita.classList.add('aggiornato');
    };

    const calcola = () => {
        let totale = 0;
        let pezzi = 0;
        campi.forEach((c) => {
            const q = Math.max(0, parseInt(c.value, 10) || 0);
            totale += q * parseFloat(c.dataset.prezzo);
            pezzi += q;
        });
        uscita.textContent = pezzi === 0
            ? 'Nessun biglietto selezionato'
            : `${pezzi} ${pezzi === 1 ? 'biglietto' : 'biglietti'}, totale ${euro(totale)}`;
    };

    campi.forEach((c) => c.addEventListener('input', () => { calcola(); batti(); }));
    calcola();
}

// Dopo un invio non valido gestito dal server, porta il focus sul riepilogo degli errori.
function focusIniziale() {
    const el = document.querySelector('[data-focus-iniziale]');
    if (el) el.focus();
}

// Menu: le voci stanno nella testata finché ci entrano. Quando non ci stanno più (finestra
// stretta, testo ingrandito) la pagina prende la classe menu-compatto: il menu si nasconde
// e il bottone Menu lo apre a schermo intero. Mentre è aperto, pagina e piè di pagina sono
// inerti; il focus va sulla prima voce, Esc lo chiude e riporta il focus sul bottone.
function menuNellaTestata() {
    const testata = document.querySelector('.testata');
    const bottone = document.querySelector('.menu-bottone');
    const menu = document.getElementById('menu');
    if (!testata || !bottone || !menu) return;

    const radice = document.documentElement;
    const fuori = document.querySelectorAll('main, footer');
    const imposta = (aperto) => {
        bottone.setAttribute('aria-expanded', String(aperto));
        menu.hidden = !aperto && radice.classList.contains('menu-compatto');
        radice.classList.toggle('menu-aperto', aperto);
        fuori.forEach((el) => { el.inert = aperto; });
    };

    // Si prova il menu in riga e si guarda se la testata trabocca
    const misura = () => {
        const aperto = bottone.getAttribute('aria-expanded') === 'true';
        radice.classList.remove('menu-compatto');
        menu.hidden = false;
        const compatto = testata.scrollWidth > testata.clientWidth;
        radice.classList.toggle('menu-compatto', compatto);
        bottone.hidden = !compatto;
        imposta(compatto && aperto);
    };

    misura();
    window.addEventListener('resize', misura);
    document.fonts?.ready.then(misura);   // i caratteri web cambiano la larghezza delle voci

    bottone.addEventListener('click', () => {
        const aperto = bottone.getAttribute('aria-expanded') !== 'true';
        imposta(aperto);
        if (aperto) menu.querySelector('a')?.focus();
    });
    document.addEventListener('keydown', (ev) => {
        if (ev.key === 'Escape' && bottone.getAttribute('aria-expanded') === 'true') {
            imposta(false);
            bottone.focus();
        }
    });
}
