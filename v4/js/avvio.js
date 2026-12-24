// Caricato nel <head> senza defer: gira prima del primo disegno della pagina.
// - classe "js": attiva gli stili che servono solo con JavaScript;
// - data-schema: solo se si è scelto chiaro o scuro; altrimenti decide il sistema, via CSS.
document.documentElement.classList.add('js');
// - classe "sabbia": la home userà l'animazione (js/sabbia.js), quindi le foto ferme non devono lampeggiare prima.
if (window.WebGL2RenderingContext && !matchMedia('(prefers-reduced-motion: reduce), print').matches) {
    document.documentElement.classList.add('sabbia');
}
try {
    const schema = localStorage.getItem('kronos-schema');
    if (schema) document.documentElement.dataset.schema = schema;
} catch { /* memoria non disponibile */ }
