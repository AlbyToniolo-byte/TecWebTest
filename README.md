# TEST PER IL PROGETTO DI TECWEB

# Kronos: Museo dei Mondi Perduti

Sito in HTML, PHP e JavaScript senza framework, con database PostgreSQL.

## Quattro versioni indipendenti

| Cartella | Versione |
|---|---|
| `v1/` | Prima versione: sfera armillare 3D, palette delle cinque mostre da `refs.md` |
| `v2/` | Seconda versione, ispirata a miligram.pt: carta e inchiostro, macchina da scrivere, sfera di puntini 3D |
| `v3/` | Terza versione: parte dalla seconda; il menu sta nella testata e diventa a schermo intero solo quando non c'è spazio. Lo stile è nei file di base, senza un foglio che li sovrascrive |
| `v4/` | Quarta versione: stesse funzioni della terza, design rifatto da zero, in bianco e nero. La home è una discesa a tutto schermo: scorrendo, ogni foto si sgretola in sabbia e diventa il mondo successivo |

Ogni cartella contiene tutto il proprio codice (pagine PHP, CSS, JavaScript, immagini e librerie): si può modificare una versione senza toccare l'altra.
In comune c'è solo il database, in `database/`: tutte le versioni leggono e scrivono gli stessi dati.

## Avvio in locale

```bash
brew install php postgresql@17
pg_ctl -D /opt/homebrew/var/postgresql@17 -l /opt/homebrew/var/log/postgresql@17.log start
createdb kronos
psql -d kronos -f database/schema.sql
psql -d kronos -f database/seed.sql
cp v1/php/config.example.php v1/php/config.php   # poi inserisci utente e password
cp v2/php/config.example.php v2/php/config.php   # le stesse credenziali
cp v3/php/config.example.php v3/php/config.php   # le stesse credenziali
cp v4/php/config.example.php v4/php/config.php   # le stesse credenziali
php -S localhost:8000
```

Su http://localhost:8000 una pagina rimanda alle quattro versioni, da http://localhost:8000/v1/ a http://localhost:8000/v4/.

## Struttura di una versione

`v1/`, `v2/` e `v3/` hanno la stessa struttura:

| Percorso | Contenuto |
|---|---|
| `index.php` | Punto di ingresso della versione: rimanda a `php/index.php` |
| `sitemap.php` | Mappa del sito per i motori di ricerca, con una voce per mostra |
| `php/index.php` | Home |
| `php/esibizioni.php` | Elenco delle mostre e calendario eventi (filtro per mostra) |
| `php/mostra.php?m=<slug>` | Pagina di una mostra: l'immagine di apertura sfuma nel colore della mostra |
| `php/visit.php` | Orari, biglietti, accessibilità e prenotazione |
| `php/gestisci.php` | Modifica e cancellazione della prenotazione (con codice ed email) |
| `php/disiscrizione.php` | Annullamento dell'iscrizione alla newsletter (link sotto il modulo di iscrizione nel piè di pagina) |
| `php/gestisci-tessera.php` | Modifica (tipo di tessera e nome) e annullamento della richiesta di tessera, con codice ed email |
| `php/tessera.php` | Livelli, controlli e campi del modulo della tessera, comuni a `support.php` e `gestisci-tessera.php` |
| `php/prenotazione.php` | Controlli, salvataggio e campi del modulo di prenotazione, comuni a `visit.php` e `gestisci.php` |
| `php/support.php` | Tessere soci, donazioni, volontariato |
| `php/shop.php` | Prodotti, carrello in sessione e ordine con ritiro al museo |
| `php/about.php` | Il nome, i temi e il gruppo di lavoro |
| `php/` | Anche connessione al database, funzioni comuni, testata e piè di pagina (`header_footer.php`), iscrizione newsletter |
| `css/style.css`, `css/layout.css` | Base, tipografia, form e struttura delle pagine |
| `css/themes.css` | Le palette delle cinque mostre (da `refs.md`) |
| `css/animazioni.css` | Effetti di movimento, tutti disattivati se il sistema chiede meno movimento |
| `js/main.js` | Menu mobile, comparse allo scorrimento, totale biglietti |
| `js/validation.js` | Validazione dei form lato client (ripetuta in PHP) |
| `js/avvio.js` | Caricato nel `<head>` prima del disegno: classe `js` e schema chiaro/scuro |
| `js/schema.js` | Modalità notte: il bottone alterna chiaro e scuro e ricorda la scelta nel browser (al primo accesso segue il sistema) |
| `js/scorrimento.js` | Effetti legati allo scorrimento con GSAP |
| `js/vendor/` | Librerie GSAP 3.13 e Three.js r186, salvate in locale |
| `img/mostre/`, `img/prodotti/` | Illustrazioni delle mostre e dei prodotti dello shop |

In più, solo in `v1/`:

| Percorso | Contenuto |
|---|---|
| `js/armilla.js` | Sfera armillare 3D della home con Three.js |

Solo in `v2/`:

| Percorso | Contenuto |
|---|---|
| `css/kronos2.css` | Stile della seconda versione, caricato dopo i fogli di base |
| `js/kronos2.js` | Menu a schermo intero, macchina da scrivere, pausa delle animazioni |
| `js/puntini.js` | Sfera di puntini 3D che si apre scorrendo (Three.js + GSAP) |

In `v3/` non c'è un foglio di stile aggiuntivo: gli stessi file (`style.css`, `layout.css`, `themes.css`, `animazioni.css`, `main.js`) contengono direttamente lo stile e il comportamento della terza versione. In più:

| Percorso | Contenuto |
|---|---|
| `js/puntini.js` | Logo di puntini 3D che si apre in un alone scorrendo (Three.js + GSAP) |
| `php/accedi.php`, `php/registrati.php`, `php/esci.php` | Accesso (nome utente o email e password), registrazione, uscita |
| `php/account.php` | Area personale: prenotazioni, tessere, ordini, newsletter; aggiunta di quello fatto senza account (con codice ed email) |
| `php/profilo.php` | Modifica di nome ed email, cambio password, eliminazione dell'account |
| `php/evento.php?id=<n>` | Pagina di un evento con la prenotazione dei posti (posti rimasti calcolati dalle prenotazioni) |
| `php/gestisci-evento.php` | Modifica (posti e nome) e cancellazione della prenotazione di un evento, con codice ed email |
| `php/eventi.php` | Posti rimasti, controlli e campi del modulo, comuni a `evento.php` e `gestisci-evento.php` |
| `php/admin.php` | Solo staff: eventi (aggiungi, modifica, cancella), chi li ha prenotati, prenotazioni delle visite dei prossimi 14 giorni |

In `v4/` ci sono tutte le pagine della terza versione, account compresi. Cambia questo:

| Percorso | Contenuto |
|---|---|
| `js/sabbia.js` | Animazione della home in WebGL2, senza librerie. Caricato solo nella home; si spegne con «riduci movimento» e, se WebGL2 manca, restano le foto ferme |
| `js/main.js`, `js/avvio.js`, `js/validation.js` | Menu, modalità notte, totale dei biglietti e validazione. Niente GSAP né Three.js |
| `css/stile.css` | Unico foglio di stile: bianco, nero e grigi; il colore è solo nelle foto (e nel rosso degli errori). Giorno e notte stanno insieme in `light-dark()` |
| `php/index.php` | Le scene della discesa, poi orari, prezzi ed eventi |
| `php/mostra.php` | Apertura con la foto a tutto schermo e, in fondo, il rimando alla mostra successiva |
| `php/funzioni.php` | In più: `foto()` (testo alternativo e copia leggera delle foto), `data_evento()`, `url_base()` |
| `php/accessibilita.php` | Dichiarazione di accessibilità, collegata dal piè di pagina |
| `img/**/*-800.webp` | Copie larghe 800 pixel, scelte dal browser con `srcset` |

Regole del corso applicate in `v4/`: titoli entro 55 caratteri e descrizioni entro 145, tutti diversi; indirizzo canonico e tag Open Graph;
testi alternativi descrittivi con il punto finale; nessun link alla pagina in cui ci si trova; tabelle con descrizione; tema scuro anche senza JavaScript.

### Account (`v3/` e `v4/`)

Il login è facoltativo: senza account si prenota e si gestisce tutto con codice ed email, come nelle altre versioni.
Account di prova (in `database/seed.sql`):

| Nome utente | Password | Ruolo |
|---|---|---|
| `admin` | `admin` | staff: anche la pagina Gestione del museo |
| `user` | `user` | visitatore |

Le password sono salvate con `password_hash()` (bcrypt); il login rigenera l'id di sessione, i moduli hanno il token CSRF,
le pagine riservate controllano accesso e ruolo lato server. Prenotazioni, tessere e ordini fatti senza account si aggiungono
all'area personale solo con il loro codice ed email: il sito non invia mail e non può verificare a chi appartiene un indirizzo.
Per un database creato prima: `psql -d kronos -f database/migrazione-utenti.sql` e poi `database/migrazione-eventi.sql` (prenotazione degli eventi).

Fuori dalle versioni:

| Percorso | Contenuto |
|---|---|
| `index.php`, `scelta.css` | Pagina di scelta tra le versioni |
| `robots.txt` | Indica le mappe del sito ed esclude le pagine di servizio |
| `database/` | Schema e dati di esempio, comuni a tutte le versioni; `migrazione-requisiti.sql`, `migrazione-tessere.sql`, `migrazione-utenti.sql` e `migrazione-eventi.sql`, in questo ordine, aggiornano un database creato con uno schema precedente senza perdere i dati |
| `docs/schema-er.drawio` | Schema E/R del database (notazione di Chen), da aprire con draw.io o app.diagrams.net; UTENTE, PRENOTAZIONE EVENTO e le relazioni Effettua, Richiede, Fa, Riguarda e Riserva riguardano solo la terza versione |
| `docs/genera_svg.py`, `docs/genera_prodotti.py` | Generano le illustrazioni nei colori di `refs.md`, per esempio `python3 docs/genera_svg.py v1/img/mostre` |
| `docs/contrasto-v4.json` | Le coppie di colori della quarta versione con il rapporto di contrasto calcolato |
| `docs/contrasto.json` | Coppie di colori verificate per il contrasto WCAG AA, comprese quelle dei link visitati (3:1 rispetto ai non visitati), per entrambe le versioni |

Il sito funziona anche con JavaScript disattivato: il menu resta sempre visibile e i form vengono validati dal server.

Le pagine sono HTML5 in sintassi XML (tag vuoti chiusi con `/>`, attributi sempre con valore, `&amp;` negli indirizzi); contenuto, presentazione e comportamento sono separati: nessuno stile o script scritto dentro l'HTML.
