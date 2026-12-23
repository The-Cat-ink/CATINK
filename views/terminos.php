<?php
$pageTitle = "Términos y Condiciones";
$pageDescription = "Términos y condiciones de uso de CatInk.";
$canonical = "https://www.catink.com.mx/terminos-condiciones";
include_once(__DIR__ . "/../layout/header.php");
include_once(__DIR__ . "/../data/conexion.php");

$result = @$con->query("SELECT contenido_pag, meta_json FROM paginas WHERE nombre_pag='terminos'");
if (!$result) {
    $result = @$con->query("SELECT contenido_pag FROM paginas WHERE nombre_pag='terminos'");
}
$row  = ($result && $result !== true && method_exists($result, 'fetch_assoc')) ? $result->fetch_assoc() : [];
$meta = json_decode($row['meta_json'] ?? '', true) ?: [];
?>

<style>
.legal-page { --cw: 860px; }

/* ─── Hero ─────────────────────────────────────────────────────── */
.legal-hero {
    padding: 72px 32px 56px;
    background: var(--card-bg);
    border-bottom: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}
.legal-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 60% 80% at 90% 40%, rgba(239,51,99,0.09), transparent 65%);
    pointer-events: none;
}
.legal-hero-inner {
    max-width: 1080px;
    margin: 0 auto;
    position: relative;
    z-index: 1;
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 40px;
    flex-wrap: wrap;
}
.legal-hero-icon {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    background: rgba(239,51,99,0.12);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    color: var(--accent);
    margin-bottom: 20px;
    border: 1px solid rgba(239,51,99,0.2);
}
.legal-hero-eyebrow {
    font-size: 0.7rem;
    font-weight: 800;
    letter-spacing: .2em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 10px;
}
.legal-hero-title {
    font-size: clamp(1.9rem, 4vw, 2.8rem);
    font-weight: 900;
    color: var(--text);
    margin: 0 0 12px;
    line-height: 1.1;
}
.legal-hero-meta {
    font-size: 0.85rem;
    color: var(--muted);
    display: flex;
    align-items: center;
    gap: 8px;
}
.legal-hero-badge {
    background: rgba(239,51,99,0.1);
    color: var(--accent);
    font-size: 0.72rem;
    font-weight: 700;
    padding: 4px 10px;
    border-radius: 20px;
    border: 1px solid rgba(239,51,99,0.2);
}

/* ─── Cuerpo ─────────────────────────────────────────────────── */
.legal-body {
    padding: 64px 32px 96px;
    background: var(--bg);
}
.legal-body-inner {
    max-width: 1080px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 220px 1fr;
    gap: 64px;
    align-items: start;
}
.legal-sidebar {
    position: sticky;
    top: 100px;
    max-height: calc(100vh - 130px);
    overflow-y: auto;
    overscroll-behavior: contain;
    padding-right: 6px;
}
.legal-sidebar::-webkit-scrollbar { width: 4px; }
.legal-sidebar::-webkit-scrollbar-track { background: transparent; }
.legal-sidebar::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }
.legal-sidebar::-webkit-scrollbar-thumb:hover { background: var(--accent); }
.legal-sidebar-label {
    font-size: 0.68rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: .18em;
    color: var(--muted);
    margin-bottom: 14px;
}
.legal-nav-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.legal-nav-list a {
    display: block;
    font-size: 0.85rem;
    color: var(--muted);
    text-decoration: none;
    padding: 7px 12px;
    border-radius: 8px;
    border-left: 2px solid transparent;
    transition: all 0.2s ease;
    font-weight: 600;
}
.legal-nav-list a:hover {
    color: var(--accent);
    border-left-color: var(--accent);
    background: rgba(239,51,99,0.06);
}
.legal-content {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 20px;
    padding: 48px 44px;
}
.legal-content .ql-editor {
    padding: 0;
    font-size: 1rem;
    line-height: 1.8;
    color: var(--text);
}
.legal-content .ql-editor h1,
.legal-content .ql-editor h2,
.legal-content .ql-editor h3 {
    color: var(--text);
    font-weight: 800;
    margin-top: 2.2em;
    margin-bottom: 0.6em;
}
.legal-content .ql-editor h2 {
    font-size: 1.2rem;
    padding-bottom: 8px;
    border-bottom: 2px solid var(--border);
}
.legal-content .ql-editor p { margin-bottom: 1em; }
.legal-content .ql-editor ul,
.legal-content .ql-editor ol { padding-left: 1.4em; margin-bottom: 1em; }
.legal-content .ql-editor a { color: var(--accent); }

/* Banner inferior */
.legal-cta {
    margin-top: 48px;
    padding: 28px 32px;
    background: rgba(239,51,99,0.07);
    border-radius: 16px;
    border: 1px solid rgba(239,51,99,0.15);
    display: flex;
    align-items: center;
    gap: 16px;
}
.legal-cta i { font-size: 1.4rem; color: var(--accent); flex-shrink: 0; }
.legal-cta p { margin: 0; font-size: 0.88rem; color: var(--muted); line-height: 1.5; }
.legal-cta a { color: var(--accent); font-weight: 700; text-decoration: none; }

/* ─── Responsive ─────────────────────────────────────────────── */
@media (max-width: 860px) {
    .legal-body-inner { grid-template-columns: 1fr; gap: 32px; }
    .legal-sidebar { position: static; }
    .legal-content { padding: 28px 22px; }
}
@media (max-width: 600px) {
    .legal-hero { padding: 48px 20px 36px; }
    .legal-body { padding: 40px 20px 64px; }
}
</style>

<div class="legal-page">

<!-- ═══ HERO ════════════════════════════════════════════════════════ -->
<section class="legal-hero">
    <div class="legal-hero-inner">
        <div>
            <div class="legal-hero-icon"><i class="bi bi-file-earmark-text-fill"></i></div>
            <p class="legal-hero-eyebrow">Documentos Legales</p>
            <h1 class="legal-hero-title"><?= htmlspecialchars($meta['hero_title'] ?? 'Términos y Condiciones') ?></h1>
            <div class="legal-hero-meta">
                <i class="bi bi-calendar3"></i>
                <span>Última actualización: <?= htmlspecialchars($meta['fecha_actualizacion'] ?? 'Julio 2025') ?></span>
                <span class="legal-hero-badge">Versión vigente</span>
            </div>
        </div>
        <div style="text-align:right; flex-shrink:0;">
            <a href="/privacidad" style="display:inline-flex; align-items:center; gap:8px; font-size:0.85rem; font-weight:700; color:var(--muted); text-decoration:none; border:1px solid var(--border); padding:10px 18px; border-radius:10px; transition:all 0.2s ease;" onmouseover="this.style.borderColor='var(--accent)';this.style.color='var(--accent)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--muted)'">
                <i class="bi bi-shield-lock"></i> Aviso de Privacidad
            </a>
        </div>
    </div>
</section>

<!-- ═══ CONTENIDO ════════════════════════════════════════════════════ -->
<section class="legal-body">
    <div class="legal-body-inner">

        <!-- Sidebar de navegación -->
        <aside class="legal-sidebar">
            <p class="legal-sidebar-label">En este documento</p>
            <ul class="legal-nav-list">
                <li><a href="#"><i class="bi bi-dot"></i> Introducción</a></li>
                <li><a href="#"><i class="bi bi-dot"></i> Uso del sitio</a></li>
                <li><a href="#"><i class="bi bi-dot"></i> Contenido</a></li>
                <li><a href="#"><i class="bi bi-dot"></i> Propiedad intelectual</a></li>
                <li><a href="#"><i class="bi bi-dot"></i> Responsabilidades</a></li>
                <li><a href="#"><i class="bi bi-dot"></i> Modificaciones</a></li>
                <li><a href="#"><i class="bi bi-dot"></i> Contacto</a></li>
            </ul>
        </aside>

        <!-- Contenido legal -->
        <div>
            <div class="legal-content">
                <div class="post-content">
                    <div class="ql-editor">
                        <?php if ($row): echo $row['contenido_pag']; else: ?>
                        <h2>Términos y Condiciones de Uso</h2>
                        <p>El contenido de Términos y Condiciones no ha sido configurado aún. Puedes editarlo desde el panel de administración en <strong>Gestión → Páginas</strong>.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="legal-cta">
                <i class="bi bi-envelope-at-fill"></i>
                <p>¿Tienes dudas sobre estos términos? <a href="/contactanos">Contáctanos</a> y resolveremos tus preguntas a la brevedad posible.</p>
            </div>
        </div>

    </div>
</section>

</div>

<script>
(function() {
    function buildLegalTOC() {
        const editor = document.querySelector('.legal-content .ql-editor');
        const navList = document.querySelector('.legal-nav-list');
        const sidebar = document.querySelector('.legal-sidebar');
        if (!editor || !navList) return;

        let headings = Array.from(editor.querySelectorAll('h1, h2, h3, h4'));
        if (headings.length === 0) {
            headings = Array.from(editor.querySelectorAll('p strong')).map(el => el.closest('p')).filter(Boolean);
        }

        if (headings.length === 0) {
            if (sidebar) sidebar.style.display = 'none';
            return;
        }

        if (sidebar) sidebar.style.display = 'block';
        navList.innerHTML = '';

        headings.forEach((h, index) => {
            const rawText = (h.textContent || '').trim();
            if (!rawText) return;

            const id = 'sec-ter-' + (index + 1);
            h.id = id;
            h.style.scrollMarginTop = '110px';

            const li = document.createElement('li');
            const a = document.createElement('a');
            a.href = '#' + id;
            a.innerHTML = '<i class="bi bi-dot"></i> ' + (rawText.length > 38 ? rawText.substring(0, 35) + '...' : rawText);
            a.title = rawText;

            a.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.getElementById(id);
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });

            li.appendChild(a);
            navList.appendChild(li);
        });

        if (window.legalTocObserver) {
            window.legalTocObserver.disconnect();
        }

        window.legalTocObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const id = entry.target.id;
                    navList.querySelectorAll('a').forEach(a => {
                        if (a.getAttribute('href') === '#' + id) {
                            a.style.color = 'var(--accent, #EF3363)';
                            a.style.borderLeftColor = 'var(--accent, #EF3363)';
                            a.style.background = 'rgba(239,51,99,0.08)';
                            a.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                        } else {
                            a.style.color = '';
                            a.style.borderLeftColor = '';
                            a.style.background = '';
                        }
                    });
                }
            });
        }, {
            rootMargin: '-80px 0px -60% 0px',
            threshold: 0
        });

        headings.forEach(h => window.legalTocObserver.observe(h));
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', buildLegalTOC);
    } else {
        buildLegalTOC();
    }
    document.addEventListener('turbo:load', buildLegalTOC);
    document.addEventListener('turbo:render', buildLegalTOC);
})();
</script>

<?php include("./../layout/footer.php"); ?>