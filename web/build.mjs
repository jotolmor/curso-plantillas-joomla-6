// Genera la web del curso en _site/ a partir de las lecciones en Markdown.
// Uso: npm install && npm run build
//
// - Cada .md de las carpetas de COURSES (curso-1-*, curso-2-*, curso-3-*) se convierte en una página HTML.
// - Los enlaces entre lecciones (.md) pasan a .html.
// - Los enlaces a codigo/ apuntan al repositorio de GitHub.
// - Las plantillas de codigo/ se empaquetan como ZIP instalables en _site/descargas/.

import fs from 'node:fs';
import path from 'node:path';
import zlib from 'node:zlib';
import { fileURLToPath } from 'node:url';
import { Marked } from 'marked';
import hljs from 'highlight.js';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const OUT = path.join(ROOT, '_site');
const REPO = process.env.GITHUB_REPOSITORY || 'jotolmor/curso-plantillas-joomla-6';
const REPO_URL = `https://github.com/${REPO}`;
const BRANCH = 'main';

const COURSES = [
    {
        dir: 'curso-1-crear-plantilla',
        key: 'crear',
        title: 'Crear una plantilla desde cero',
        short: 'Curso 1 · Crear',
        intro: 'Escribe una plantilla completa para Joomla 6: manifiesto, esqueleto HTML, posiciones, CSS y JS con el Web Asset Manager, parámetros, páginas de error e idiomas. Termina instalándola desde un ZIP.',
    },
    {
        dir: 'curso-2-modificar-plantilla',
        key: 'modificar',
        title: 'Modificar cualquier plantilla',
        short: 'Curso 2 · Modificar',
        intro: 'Cambia Cassiopeia o una plantilla de terceros sin perder nada al actualizar: opciones, módulos, user.css, plantillas hijas y overrides de módulos, componentes y layouts.',
    },
    {
        dir: 'curso-3-php-para-plantillas',
        key: 'php',
        title: 'PHP para plantillas',
        short: 'Curso 3 · PHP',
        intro: 'Entiende cada línea de PHP de una plantilla y escribe la tuya: sintaxis en HTML, arrays, funciones, objetos de Joomla, contexto de la página, seguridad, assets desde PHP y datos en los overrides. Con scripts para practicar en la consola.',
    },
];

// ---------------------------------------------------------------- utilidades

const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

const slugify = (s) => s
    .toLowerCase()
    .normalize('NFD').replace(/[̀-ͯ]/g, '')
    .replace(/<[^>]+>/g, '')
    .replace(/[^a-z0-9\s-]/g, '')
    .trim().replace(/\s+/g, '-');

const stripTags = (s) => s.replace(/<[^>]+>/g, '');
const inlineMd = new Marked({ gfm: true });

// ---------------------------------------------------------------- lecciones

function loadLessons() {
    const all = [];
    for (const course of COURSES) {
        const files = fs.readdirSync(path.join(ROOT, course.dir)).filter((f) => f.endsWith('.md')).sort();
        course.lessons = files.map((file) => {
            const src = fs.readFileSync(path.join(ROOT, course.dir, file), 'utf8');
            const h1 = (src.match(/^# (.+)$/m) || [, file])[1].trim();
            const num = (file.match(/^(\d+)/) || [, ''])[1];
            const goal = (src.match(/^\*\*Objetivo:\*\*\s*(.+)$/m) || [, ''])[1].trim();
            const lesson = {
                course,
                file,
                num: String(Number(num)),
                // titleHtml: con <code>/<em> para pintar; title: texto plano para <title> y atributos
                titleHtml: inlineMd.parseInline(h1.replace(/^Lección\s+\d+\s*·\s*/, '')),
                title: h1.replace(/^Lección\s+\d+\s*·\s*/, '').replace(/[`*]/g, ''),
                goal,
                src,
                srcPath: `${course.dir}/${file}`,
                outPath: `${course.dir}/${file.replace(/\.md$/, '.html')}`,
            };
            all.push(lesson);
            return lesson;
        });
    }
    all.forEach((l, i) => { l.prev = all[i - 1]; l.next = all[i + 1]; });
    return all;
}

// ---------------------------------------------------------------- markdown

function makeMarked(srcPath, toc) {
    const srcDir = path.posix.dirname(srcPath);
    const outDir = srcDir; // misma estructura de carpetas en _site

    const resolveHref = (href) => {
        if (/^(https?:|mailto:|#)/.test(href)) return { href, external: /^https?:/.test(href) };
        const [p, hash = ''] = href.split('#');
        const target = path.posix.normalize(path.posix.join(srcDir, p));
        if (target === 'README.md') {
            return { href: path.posix.relative(outDir, 'index.html') + (hash ? '#' + hash : '') };
        }
        if (target.endsWith('.md')) {
            return { href: path.posix.relative(outDir, target.replace(/\.md$/, '.html')) + (hash ? '#' + hash : '') };
        }
        // Código: al repositorio
        const abs = path.join(ROOT, target);
        const kind = fs.existsSync(abs) && fs.statSync(abs).isDirectory() ? 'tree' : 'blob';
        return { href: `${REPO_URL}/${kind}/${BRANCH}/${target}`, external: true };
    };

    const marked = new Marked({ gfm: true });
    marked.use({
        renderer: {
            heading({ tokens, depth }) {
                const html = this.parser.parseInline(tokens);
                if (depth === 1) return ''; // el título se pinta en la cabecera de la página
                const id = slugify(stripTags(html));
                if (depth === 2) toc.push({ id, text: stripTags(html) });
                return `<h${depth} id="${id}"><a class="ancla" href="#${id}" aria-hidden="true" tabindex="-1">#</a>${html}</h${depth}>\n`;
            },
            link({ href, title, tokens }) {
                const text = this.parser.parseInline(tokens);
                const r = resolveHref(href);
                const ext = r.external ? ' rel="noopener" class="externo"' : '';
                return `<a href="${esc(r.href)}"${title ? ` title="${esc(title)}"` : ''}${ext}>${text}</a>`;
            },
            code({ text, lang }) {
                const language = (lang || '').trim().split(/\s+/)[0];
                const map = { powershell: 'powershell', php: 'php', xml: 'xml', html: 'xml', json: 'json', css: 'css', js: 'javascript', ini: 'ini', markdown: 'markdown' };
                let body;
                if (map[language] && hljs.getLanguage(map[language])) {
                    body = hljs.highlight(text, { language: map[language] }).value;
                } else {
                    body = esc(text);
                }
                const label = language ? `<span class="codigo__lengua">${esc(language)}</span>` : '';
                return `<figure class="codigo">${label}<button class="codigo__copiar" type="button">Copiar</button><pre><code class="hljs">${body}</code></pre></figure>\n`;
            },
            blockquote({ tokens }) {
                return `<aside class="nota">${this.parser.parse(tokens)}</aside>\n`;
            },
        },
    });
    // Las tablas usan el renderer por defecto; en lessonPage() se envuelven para el scroll en móvil.
    return marked;
}

// ---------------------------------------------------------------- HTML

function layout({ title, description, depth, body, bodyClass = '', course = null }) {
    const up = depth ? '../'.repeat(depth) : './';
    return `<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${esc(title)}</title>
<meta name="description" content="${esc(description)}">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Atkinson+Hyperlegible:ital,wght@0,400;0,700;1,400&family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700;12..96,800&family=JetBrains+Mono:wght@400;600&display=swap">
<link rel="stylesheet" href="${up}assets/estilos.css">
<link rel="icon" href="${up}assets/icono.svg" type="image/svg+xml">
</head>
<body class="${bodyClass}${course ? ' curso-' + course.key : ''}">
<a class="saltar" href="#contenido">Saltar al contenido</a>
${body}
<script src="${up}assets/web.js" defer></script>
</body>
</html>
`;
}

function siteHeader(up, current = '') {
    const link = (href, label, key) => `<a href="${up}${href}"${current === key ? ' aria-current="page"' : ''}>${label}</a>`;
    return `<header class="barra">
    <a class="barra__marca" href="${up}index.html"><img src="${up}assets/icono.svg" alt="" width="28" height="28"> Plantillas Joomla 6</a>
    <nav class="barra__nav" aria-label="Cursos">
        ${link('curso-1-crear-plantilla/00-preparar-el-entorno.html', 'Crear', 'crear')}
        ${link('curso-2-modificar-plantilla/01-mapa-de-opciones.html', 'Modificar', 'modificar')}
        ${link('curso-3-php-para-plantillas/00-preparar-php.html', 'PHP', 'php')}
        ${link('index.html#descargas', 'Descargas', 'descargas')}
        <a href="${REPO_URL}" rel="noopener" class="externo">GitHub</a>
    </nav>
</header>`;
}

function lessonPage(lesson) {
    const toc = [];
    const marked = makeMarked(lesson.srcPath, toc);
    let html = marked.parse(lesson.src);
    // Quitar la línea de "Objetivo" (se muestra en la cabecera) y los "Siguiente:" finales (hay navegación propia)
    html = html.replace(/<p><strong>Objetivo:<\/strong>[\s\S]*?<\/p>\n?/, '');
    html = html.replace(/<p>(➡️|🎉)[\s\S]*?<\/p>\n?$/, '');
    html = html.replace(/<table>/g, '<div class="tabla"><table>').replace(/<\/table>/g, '</table></div>');

    const up = '../';
    const c = lesson.course;
    const nav = c.lessons.map((l) => `<li><a href="${l.file.replace(/\.md$/, '.html')}"${l === lesson ? ' aria-current="page"' : ''}><span class="indice__num">${l.num}</span><span>${l.titleHtml}</span></a></li>`).join('\n');
    const others = COURSES.filter((x) => x !== c)
        .map((o) => `<p class="indice__otro"><a href="${up}${o.lessons[0].outPath}">Ir a ${esc(o.short)}</a></p>`)
        .join('\n            ');

    const pager = (l, rel, label) => l
        ? `<a class="paso paso--${rel}" href="${up}${l.outPath}"><span class="paso__etiqueta">${label}</span><span class="paso__titulo">${l.titleHtml}</span></a>`
        : '<span></span>';

    const tocHtml = toc.length > 2
        ? `<nav class="en-pagina" aria-label="En esta lección"><p class="en-pagina__titulo">En esta lección</p><ul>${toc.map((t) => `<li><a href="#${t.id}">${t.text}</a></li>`).join('')}</ul></nav>`
        : '';

    const body = `${siteHeader(up, c.key)}
<div class="leccion">
    <aside class="indice" aria-label="Lecciones de ${esc(c.title)}">
        <button class="indice__abrir" type="button" aria-expanded="false" aria-controls="indice-lista">Lecciones de este curso</button>
        <div id="indice-lista" class="indice__cuerpo">
            <p class="indice__curso">${esc(c.short)}</p>
            <ol class="indice__lista">${nav}</ol>
            ${others}
        </div>
    </aside>
    <main id="contenido" class="leccion__texto">
        <header class="leccion__cabecera">
            <p class="leccion__numero">Lección ${lesson.num} de ${c.lessons.at(-1).num} · ${esc(c.title)}</p>
            <h1>${lesson.titleHtml}</h1>
            ${lesson.goal ? `<p class="leccion__objetivo">${marked.parseInline(lesson.goal.charAt(0).toUpperCase() + lesson.goal.slice(1))}</p>` : ''}
        </header>
        ${tocHtml}
        <div class="prosa">
${html}
        </div>
        <nav class="pasos" aria-label="Lección anterior y siguiente">
            ${pager(lesson.prev, 'anterior', 'Anterior')}
            ${pager(lesson.next, 'siguiente', 'Siguiente')}
        </nav>
    </main>
</div>
${siteFooter()}`;

    return layout({
        title: `${lesson.title} · ${c.short} · Plantillas Joomla 6`,
        description: lesson.goal.replace(/[*`]/g, ''),
        depth: 1,
        body,
        bodyClass: 'pagina-leccion',
        course: c,
    });
}

function siteFooter() {
    return `<footer class="pie">
    <p>Curso de autoaprendizaje sobre plantillas para Joomla 6. Basado en la <a href="https://guide.joomla.org/es/guia-de-usuario-explicaciones/plantillas/plantillas-modificadas-es-es" rel="noopener">guía de usuario oficial de Joomla</a> y el <a href="https://manual.joomla.org/" rel="noopener">manual del desarrollador</a>.</p>
    <p>Proyecto independiente, no afiliado a Joomla ni a Open Source Matters. Código de ejemplo bajo licencia GPL-2.0-or-later. <a href="${REPO_URL}" rel="noopener">Código fuente en GitHub</a>.</p>
</footer>`;
}

function homePage() {
    const list = (c) => `<ol class="temario">${c.lessons.map((l) => `<li><a href="${l.outPath}"><span class="temario__num">${l.num}</span><span class="temario__titulo">${l.titleHtml}</span></a></li>`).join('')}</ol>`;
    const pos = (name, cls, inner) => `<section class="pos ${cls}" data-pos="${name}">${inner}</section>`;

    const body = `<div class="maqueta" data-posiciones="on">
    <div class="maqueta__control">
        <button class="interruptor" type="button" aria-pressed="true">Ver posiciones</button>
        <p class="interruptor__ayuda">Esta portada está montada como una plantilla Joomla. Así se ven sus posiciones al añadir <code>?tp=1</code> a la URL.</p>
    </div>
    ${pos('menu', 'pos--menu', siteHeader('./'))}
    ${pos('banner', 'pos--banner', `
        <h1 class="titular">Plantillas Joomla&nbsp;6, desde cero y a medida</h1>
        <p class="entradilla">Tres cursos prácticos en español. En el primero escribes tu propia plantilla línea a línea. En el segundo aprendes a cambiar cualquier plantilla sin perder nada cuando Joomla se actualiza. En el tercero entiendes y escribes el PHP que hay detrás.</p>
        <p class="acciones">
            <a class="boton boton--crear" href="${COURSES[0].lessons[0].outPath}">Empezar el curso 1</a>
            <a class="boton boton--modificar" href="${COURSES[1].lessons[0].outPath}">Ir al curso 2</a>
            <a class="boton boton--php" href="${COURSES[2].lessons[0].outPath}">Ir al curso 3</a>
        </p>`)}
    <div class="maqueta__cuerpo">
        ${pos('main', 'pos--main', COURSES.map((c) => `
            <article class="curso curso-${c.key}">
                <h2>${esc(c.title)}</h2>
                <p>${esc(c.intro)}</p>
                ${list(c)}
            </article>`).join(''))}
        ${pos('sidebar-right', 'pos--lateral', `
            <div class="bloque" id="descargas">
                <h2>Descargas</h2>
                <p>Las dos plantillas de ejemplo, listas para <em>Sistema → Instalar → Extensiones</em>. Probadas en Joomla 6.2.</p>
                <ul class="descargas">
                    <li><a href="descargas/tpl_miplantilla.zip" download>tpl_miplantilla.zip</a><span>Plantilla completa del curso 1</span></li>
                    <li><a href="descargas/tpl_cassiopeia_mihija.zip" download>tpl_cassiopeia_mihija.zip</a><span>Plantilla hija de Cassiopeia del curso 2</span></li>
                </ul>
                <p><a class="externo" href="${REPO_URL}/tree/${BRANCH}/codigo" rel="noopener">Ver el código en GitHub</a></p>
            </div>
            <div class="bloque">
                <h2>Qué necesitas</h2>
                <ul>
                    <li>Joomla 6 en local (XAMPP o Laragon)</li>
                    <li>Un editor de código</li>
                    <li>HTML y CSS básicos; el PHP lo explica a fondo el curso 3</li>
                </ul>
            </div>`)}
    </div>
    ${pos('footer', 'pos--pie', siteFooter())}
</div>`;

    return layout({
        title: 'Plantillas Joomla 6 · Cursos para crear y modificar plantillas',
        description: 'Cursos prácticos en español para crear plantillas de Joomla 6 desde cero, modificar cualquier plantilla con plantillas hijas y overrides, y dominar el PHP de las plantillas.',
        depth: 0,
        body,
        bodyClass: 'pagina-inicio',
    });
}

// ---------------------------------------------------------------- ZIP mínimo (sin dependencias)

function zipDir(dir, outFile) {
    const files = [];
    const walk = (d) => {
        for (const e of fs.readdirSync(d, { withFileTypes: true })) {
            const p = path.join(d, e.name);
            e.isDirectory() ? walk(p) : files.push(p);
        }
    };
    walk(dir);
    files.sort();

    const local = [];
    const central = [];
    let offset = 0;
    for (const f of files) {
        const name = Buffer.from(path.relative(dir, f).split(path.sep).join('/'), 'utf8');
        const data = fs.readFileSync(f);
        const comp = zlib.deflateRawSync(data);
        const crc = zlib.crc32(data) >>> 0;
        const head = Buffer.alloc(30);
        head.writeUInt32LE(0x04034b50, 0); head.writeUInt16LE(20, 4); head.writeUInt16LE(0x0800, 6);
        head.writeUInt16LE(8, 8); head.writeUInt32LE(0, 10); head.writeUInt32LE(crc, 14);
        head.writeUInt32LE(comp.length, 18); head.writeUInt32LE(data.length, 22);
        head.writeUInt16LE(name.length, 26); head.writeUInt16LE(0, 28);
        local.push(head, name, comp);

        const cen = Buffer.alloc(46);
        cen.writeUInt32LE(0x02014b50, 0); cen.writeUInt16LE(20, 4); cen.writeUInt16LE(20, 6);
        cen.writeUInt16LE(0x0800, 8); cen.writeUInt16LE(8, 10); cen.writeUInt32LE(0, 12);
        cen.writeUInt32LE(crc, 16); cen.writeUInt32LE(comp.length, 20); cen.writeUInt32LE(data.length, 24);
        cen.writeUInt16LE(name.length, 28); cen.writeUInt32LE(offset, 42);
        central.push(cen, name);
        offset += head.length + name.length + comp.length;
    }
    const cenBuf = Buffer.concat(central);
    const end = Buffer.alloc(22);
    end.writeUInt32LE(0x06054b50, 0); end.writeUInt16LE(files.length, 8); end.writeUInt16LE(files.length, 10);
    end.writeUInt32LE(cenBuf.length, 12); end.writeUInt32LE(offset, 16);
    fs.writeFileSync(outFile, Buffer.concat([...local, cenBuf, end]));
}

// ---------------------------------------------------------------- construir

fs.rmSync(OUT, { recursive: true, force: true });
fs.mkdirSync(path.join(OUT, 'assets'), { recursive: true });
fs.mkdirSync(path.join(OUT, 'descargas'), { recursive: true });

const lessons = loadLessons();
for (const l of lessons) {
    const dest = path.join(OUT, l.outPath);
    fs.mkdirSync(path.dirname(dest), { recursive: true });
    fs.writeFileSync(dest, lessonPage(l));
}
fs.writeFileSync(path.join(OUT, 'index.html'), homePage());

for (const f of fs.readdirSync(path.join(ROOT, 'web', 'assets'))) {
    fs.copyFileSync(path.join(ROOT, 'web', 'assets', f), path.join(OUT, 'assets', f));
}
fs.writeFileSync(path.join(OUT, '.nojekyll'), '');

zipDir(path.join(ROOT, 'codigo', 'miplantilla'), path.join(OUT, 'descargas', 'tpl_miplantilla.zip'));
zipDir(path.join(ROOT, 'codigo', 'cassiopeia_mihija'), path.join(OUT, 'descargas', 'tpl_cassiopeia_mihija.zip'));

console.log(`Web generada en _site/ (${lessons.length} lecciones + portada + 2 ZIP)`);
