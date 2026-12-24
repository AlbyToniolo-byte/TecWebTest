// La discesa della home: ogni foto si sgretola in sabbia e si ricompone nel mondo successivo.
// WebGL2 senza librerie: una libreria 3D peserebbe centinaia di KB per due soli shader.
//
// Come funziona: la finestra è divisa in celle di pochi pixel. Una cella ferma la disegna il piano (la foto nitida);
// quando il fronte la raggiunge il piano la lascia nera e al suo posto vola un granello dello stesso colore.
// Piano e granelli calcolano la fase con la stessa funzione, quindi non si vedono giunture.
//
// Accessibilità: dopo l'apertura (3,4 secondi, sotto i 5 di WCAG 2.2.2) si muove solo in risposta a scorrimento
// e puntatore. Il canvas è aria-hidden: le foto vere, con il testo alternativo, restano nelle sezioni.
// js/avvio.js mette la classe "sabbia" solo se non è chiesto meno movimento; senza, si vedono le foto ferme.

const COMUNE = `#version 300 es
precision highp float;
precision highp int;
uniform vec2 griglia;       // colonne e righe di celle
uniform float passaggio;    // 0 = foto A, 1 = foto B
uniform float apertura;     // 0-1 durante l'ingresso, poi 1
uniform vec2 puntatore;     // 0-1, origine in alto a sinistra
uniform float vento;        // forza del soffio del puntatore
uniform float aspetto;
uniform sampler2D fotoA, fotoB;
uniform vec4 taglioA, taglioB;   // scala e scarto, come object-fit: cover

float caso(vec2 c) {
    uvec2 q = uvec2(c) * uvec2(1597334677u, 3812015801u);
    uint n = (q.x ^ q.y) * 1597334677u;
    n ^= n >> 15; n *= 2246822519u; n ^= n >> 13;
    return float(n) / 4294967295.0;
}
float rumore(vec2 p) {
    vec2 i = floor(p), f = fract(p);
    f = f * f * (3.0 - 2.0 * f);
    i += 64.0;
    return mix(mix(caso(i), caso(i + vec2(1, 0)), f.x), mix(caso(i + vec2(0, 1)), caso(i + vec2(1, 1)), f.x), f.y);
}
// Fase di una cella: 0 ferma sulla prima foto, 1 ferma sulla seconda. Il fronte sale dal basso, frastagliato.
float fase(vec2 uv, float h, float p) {
    float fronte = 0.5 * (1.0 - uv.y) + 0.4 * rumore(uv * vec2(4.0 * aspetto, 4.0)) + 0.1 * h;
    return clamp((p - fronte * 0.5) / 0.5, 0.0, 1.0);
}
float soffio(vec2 uv, float h) {
    float d = length((uv - puntatore) * vec2(aspetto, 1.0));
    return max(0.0, 0.7 * vento * smoothstep(0.22, 0.0, d) - 0.7 * h);
}
`;

const GRANELLI = COMUNE + `
uniform float lato;         // lato di una cella in pixel
out vec3 colore;
out float volo;

void main() {
    float colonne = griglia.x;
    vec2 cella = vec2(mod(float(gl_VertexID), colonne), floor(float(gl_VertexID) / colonne));
    vec2 uv = (cella + 0.5) / griglia;
    float h = caso(cella), k = caso(cella + 7919.0);
    vec3 a = texture(fotoA, uv * taglioA.xy + taglioA.zw).rgb;
    vec2 pos = uv;
    float luce = 1.0;

    if (apertura < 1.0) {
        // Ingresso: un disco di sabbia che gira e cade al suo posto
        float t = fase(uv, h, apertura);
        volo = 1.0 - t;
        float cade = t * t * (3.0 - 2.0 * t);
        float raggio = 0.1 + 0.75 * k * (0.55 + 0.45 * caso(cella + 104729.0));
        float angolo = 6.2832 * h + 1.6 / (raggio + 0.2) + apertura * 2.4;
        vec2 disco = vec2(0.5, 0.36) + vec2(cos(angolo) / aspetto * 1.5, sin(angolo) * 0.4) * raggio;
        pos = mix(disco, uv, cade);
        pos.y -= 0.18 * sin(3.1416 * t) * h;
        luce = mix(1.5, 1.0, cade) * smoothstep(0.0, 0.08, apertura);
        colore = a + 0.12 * (1.0 - cade);
        if (t >= 1.0) volo = -1.0;
    } else {
        float t = fase(uv, h, passaggio);
        float arco = sin(3.1416 * t);
        float s = soffio(uv, h);
        float giro = 6.2832 * 1.5 * rumore(uv * 3.0 + t * 0.8);
        // i granelli vicini (k alto) volano più lontano e sembrano più grandi: dà la profondità
        pos += arco * (0.04 + 0.34 * k * k) * vec2(cos(giro) / aspetto, sin(giro));
        pos.y += arco * 0.14 * (k - 0.35);
        vec2 via = normalize((uv - puntatore) * vec2(aspetto, 1.0) + 0.0001) + 1.6 * vec2(cos(k * 40.0), sin(k * 40.0));
        pos += s * (0.03 + 0.12 * k) * via * vec2(1.0 / aspetto, 1.0);
        volo = max(arco, min(1.0, s * 2.0));
        vec3 b = texture(fotoB, uv * taglioB.xy + taglioB.zw).rgb;
        colore = mix(a, b, smoothstep(0.35, 0.65, t));
        if (volo < 0.001) volo = -1.0;
    }
    colore *= luce;
    // le celle ferme le disegna il piano: qui finiscono fuori dallo schermo
    gl_Position = volo < 0.0 ? vec4(2.0, 2.0, 2.0, 1.0) : vec4(pos.x * 2.0 - 1.0, 1.0 - pos.y * 2.0, 0.0, 1.0);
    gl_PointSize = lato * mix(1.0, 0.5 + 0.9 * k * k, smoothstep(0.0, 0.35, volo));
}`;

const COLORE_GRANELLO = `#version 300 es
precision highp float;
in vec3 colore;
in float volo;
out vec4 esce;
void main() {
    if (volo > 0.15 && length(gl_PointCoord - 0.5) > 0.5) discard;
    esce = vec4(colore, 1.0);
}`;

const PIANO = `#version 300 es
void main() {
    vec2 p = vec2((gl_VertexID << 1) & 2, gl_VertexID & 2);
    gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`;

const COLORE_PIANO = COMUNE + `
uniform vec2 finestra;
out vec4 esce;
void main() {
    vec2 uv = vec2(gl_FragCoord.x, finestra.y - gl_FragCoord.y) / finestra;
    vec2 cella = floor(uv * griglia);
    vec2 centro = (cella + 0.5) / griglia;
    float h = caso(cella);
    vec3 nero = vec3(0.0);
    vec3 a = texture(fotoA, uv * taglioA.xy + taglioA.zw).rgb;
    if (apertura < 1.0) {
        esce = vec4(fase(centro, h, apertura) >= 1.0 ? a : nero, 1.0);
        return;
    }
    // a scena ferma il rumore non serve, ed è la parte che costa
    float t = passaggio <= 0.0 || passaggio >= 1.0 ? passaggio : fase(centro, h, passaggio);
    if (soffio(centro, h) > 0.0) { esce = vec4(nero, 1.0); return; }
    vec3 b = texture(fotoB, uv * taglioB.xy + taglioB.zw).rgb;
    esce = vec4(t <= 0.0 ? a : t >= 1.0 ? b : nero, 1.0);
}`;

const DURATA_APERTURA = 3400;
const GRANELLI_MAX = 170000;

function avviaDiscesa(discesa) {
    const radice = document.documentElement;
    const rinuncia = () => radice.classList.remove('sabbia');   // tornano le foto ferme
    const canvas = discesa.querySelector('canvas');
    const scene = [...discesa.querySelectorAll('.scena')];
    const foto = scene.map((s) => s.querySelector('img'));
    const gl = canvas.getContext('webgl2', { alpha: false, antialias: false });
    if (!gl) return rinuncia();

    const programma = (vertici, frammenti) => {
        const p = gl.createProgram();
        [[gl.VERTEX_SHADER, vertici], [gl.FRAGMENT_SHADER, frammenti]].forEach(([tipo, testo]) => {
            const s = gl.createShader(tipo);
            gl.shaderSource(s, testo);
            gl.compileShader(s);
            gl.attachShader(p, s);
        });
        gl.linkProgram(p);
        if (!gl.getProgramParameter(p, gl.LINK_STATUS)) {
            throw new Error(gl.getProgramInfoLog(p) || gl.getAttachedShaders(p).map((s) => gl.getShaderInfoLog(s)).join('\n'));
        }
        const posti = {};
        return { p, u: (nome) => (posti[nome] ??= gl.getUniformLocation(p, nome)) };
    };
    const piano = programma(PIANO, COLORE_PIANO);
    const granelli = programma(GRANELLI, COLORE_GRANELLO);
    gl.bindVertexArray(gl.createVertexArray());

    const trame = [];
    const inArrivo = [];
    const carica = (i) => {
        if (!foto[i] || inArrivo[i]) return inArrivo[i];
        foto[i].loading = 'eager';
        inArrivo[i] = foto[i].decode().then(() => {
            const t = gl.createTexture();
            gl.bindTexture(gl.TEXTURE_2D, t);
            gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA, gl.RGBA, gl.UNSIGNED_BYTE, foto[i]);
            gl.generateMipmap(gl.TEXTURE_2D);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
            gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
            trame[i] = t;
            chiedi();
        });
        return inArrivo[i];
    };

    let righe = 1, colonne = 1, lato = 3;
    const tagli = [];
    const misura = () => {
        // le foto sono larghe 1600 pixel: un canvas molto più fitto dimezza i fotogrammi senza mostrare di più
        const scala = Math.min(window.devicePixelRatio || 1, Math.max(1, 1920 / canvas.clientWidth), 2);
        canvas.width = Math.round(canvas.clientWidth * scala);
        canvas.height = Math.round(canvas.clientHeight * scala);
        lato = Math.max(2.5 * scala, Math.sqrt((canvas.width * canvas.height) / GRANELLI_MAX));
        colonne = Math.ceil(canvas.width / lato);
        righe = Math.ceil(canvas.height / lato);
        const finestra = canvas.width / canvas.height;
        foto.forEach((img, i) => {
            const suo = img.getAttribute('width') / img.getAttribute('height');
            // il punto da tenere in vista è quello del CSS, così foto ferme e animate hanno lo stesso taglio
            const [fx, fy] = getComputedStyle(img).objectPosition.split(' ').map((v) => parseFloat(v) / 100);
            const sx = Math.min(1, finestra / suo);
            const sy = Math.min(1, suo / finestra);
            tagli[i] = [sx, sy, (1 - sx) * fx, (1 - sy) * fy];
        });
        chiedi();
    };

    // Posizione nella discesa: 2.4 = tra la terza e la quarta scena. Le foto stanno ferme a inizio e fine tratto.
    const posizione = () => {
        const cime = scene.map((s) => s.getBoundingClientRect().top);
        let i = 0;
        while (i < cime.length - 1 && cime[i + 1] <= 0) i += 1;
        if (i === cime.length - 1) return i;
        const tratto = Math.max(0, -cime[i]) / (cime[i + 1] - cime[i]);
        return i + Math.min(1, Math.max(0, (tratto - 0.15) / 0.7));
    };

    let attuale = posizione();
    let inizio = attuale > 0 ? -Infinity : null;   // chi torna a metà pagina non rivede l'apertura
    let vento = 0;
    let puntatore = [0.5, 0.5];
    let richiesto = 0;
    let ultimo = 0;

    const chiedi = () => { if (!richiesto) richiesto = requestAnimationFrame(disegna); };

    const disegna = (ora) => {
        richiesto = 0;
        const dt = Math.min(50, ora - ultimo || 16);
        ultimo = ora;
        if (discesa.getBoundingClientRect().bottom < 0) return;   // fuori vista: niente lavoro

        const meta = posizione();
        // il movimento insegue lo scorrimento, così la rotella a scatti non si vede; i salti lunghi (link, Fine) sono immediati
        attuale = Math.abs(meta - attuale) > 1.5 ? meta : attuale + (meta - attuale) * (1 - Math.exp(-dt / 110));
        if (Math.abs(meta - attuale) < 0.0005) attuale = meta;
        vento *= Math.exp(-dt / 420);
        if (vento < 0.01) vento = 0;

        const i = Math.min(scene.length - 1, Math.floor(attuale));
        const j = Math.min(scene.length - 1, i + 1);
        carica(i);
        carica(j);
        if (!trame[i]) return;   // carica() richiama il disegno appena la foto è pronta
        inizio ??= ora;
        if (meta > 0) inizio -= dt * 5;   // chi scorre subito non aspetta la fine dell'apertura
        const apertura = Math.min(1, (ora - inizio) / DURATA_APERTURA);
        const passaggio = trame[j] ? attuale - i : 0;

        gl.viewport(0, 0, canvas.width, canvas.height);
        gl.activeTexture(gl.TEXTURE0);
        gl.bindTexture(gl.TEXTURE_2D, trame[i]);
        gl.activeTexture(gl.TEXTURE1);
        gl.bindTexture(gl.TEXTURE_2D, trame[j] ?? trame[i]);
        [piano, granelli].forEach(({ p, u }) => {
            gl.useProgram(p);
            gl.uniform2f(u('griglia'), colonne, righe);
            gl.uniform1f(u('passaggio'), passaggio);
            gl.uniform1f(u('apertura'), apertura);
            gl.uniform2f(u('puntatore'), ...puntatore);
            gl.uniform1f(u('vento'), vento);
            gl.uniform1f(u('aspetto'), canvas.width / canvas.height);
            gl.uniform1i(u('fotoA'), 0);
            gl.uniform1i(u('fotoB'), 1);
            gl.uniform4f(u('taglioA'), ...tagli[i]);
            gl.uniform4f(u('taglioB'), ...tagli[j]);
        });
        gl.useProgram(piano.p);
        gl.uniform2f(piano.u('finestra'), canvas.width, canvas.height);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
        // a scena ferma basta il piano
        if (apertura < 1 || vento > 0 || (passaggio > 0 && passaggio < 1)) {
            gl.useProgram(granelli.p);
            gl.uniform1f(granelli.u('lato'), lato);
            gl.drawArrays(gl.POINTS, 0, colonne * righe);
        }
        if (apertura < 1 || vento > 0 || attuale !== meta) chiedi();
        else ultimo = 0;
    };

    misura();
    carica(Math.floor(attuale)).catch(rinuncia);
    window.addEventListener('scroll', chiedi, { passive: true });
    new ResizeObserver(misura).observe(canvas);
    canvas.addEventListener('webglcontextlost', rinuncia);
    // Il puntatore soffia via la sabbia; sul tocco no, perché lì il dito scorre la pagina
    discesa.addEventListener('pointermove', (ev) => {
        if (ev.pointerType !== 'mouse') return;
        const r = canvas.getBoundingClientRect();
        puntatore = [(ev.clientX - r.left) / r.width, (ev.clientY - r.top) / r.height];
        vento = Math.min(1, vento + Math.hypot(ev.movementX, ev.movementY) / 220);
        chiedi();
    });
}

if (document.documentElement.classList.contains('sabbia')) {
    const discesa = document.querySelector('.discesa');
    try {
        if (discesa) avviaDiscesa(discesa);
    } catch (errore) {
        console.error(errore);
        document.documentElement.classList.remove('sabbia');
    }
}
