<?php
$pageTitle = "Contacto";
$pageDescription = "Contacta a CatInk para dudas, colaboraciones, publicidad o prensa.";
$canonical = "https://www.catink.com.mx/contactanos";
include_once(__DIR__ . "/../layout/header.php");
include_once(__DIR__ . "/../data/conexion.php");

$resPag = @$con->query("SELECT contenido_pag, meta_json FROM paginas WHERE nombre_pag='contacto'");
if (!$resPag) {
    $resPag = @$con->query("SELECT contenido_pag FROM paginas WHERE nombre_pag='contacto'");
}
$row  = ($resPag && $resPag !== true && method_exists($resPag, 'fetch_assoc')) ? $resPag->fetch_assoc() : [];
$meta = json_decode($row['meta_json'] ?? '', true) ?: [];

$horario = $meta['horario'] ?? [
    ['dia' => 'Lunes – Viernes', 'hora' => '9:00 – 18:00 hrs'],
    ['dia' => 'Sábado', 'hora' => '10:00 – 14:00 hrs'],
    ['dia' => 'Domingo', 'hora' => 'Cerrado']
];
?>

<style>
.cnt-page { --cw: 1080px; }

/* ─── Hero ─────────────────────────────────────────────────────── */
.cnt-hero {
    padding: 72px 32px 56px;
    background: var(--card-bg);
    border-bottom: 1px solid var(--border);
    position: relative;
    overflow: hidden;
}
.cnt-hero::before {
    content: '';
    position: absolute;
    inset: 0;
    background: radial-gradient(ellipse 55% 70% at 85% 30%, rgba(239,51,99,0.1), transparent 65%);
    pointer-events: none;
}
.cnt-hero-inner { max-width: var(--cw); margin: 0 auto; position: relative; z-index: 1; }
.cnt-hero-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(239,51,99,0.1); color: var(--accent);
    font-size: 0.7rem; font-weight: 800; letter-spacing: .18em;
    text-transform: uppercase; padding: 6px 14px; border-radius: 30px;
    border: 1px solid rgba(239,51,99,0.2); margin-bottom: 20px;
}
.cnt-hero-title {
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 900; color: var(--text);
    margin: 0 0 14px; line-height: 1.1;
}
.cnt-hero-sub { font-size: 1.05rem; color: var(--muted); max-width: 520px; line-height: 1.65; margin: 0; }

/* ─── Main Split ─────────────────────────────────────────────────── */
.cnt-main { padding: 64px 32px 96px; background: var(--bg); }
.cnt-inner {
    max-width: var(--cw);
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 480px;
    gap: 64px;
    align-items: start;
}

/* ─── Columna info ──────────────────────────────────────────────── */
.cnt-info-title { font-size: 1.4rem; font-weight: 900; color: var(--text); margin: 0 0 8px; }
.cnt-info-sub { font-size: 0.95rem; color: var(--muted); line-height: 1.65; margin: 0 0 36px; }
.cnt-contact-list { list-style: none; padding: 0; margin: 0 0 40px; display: flex; flex-direction: column; gap: 20px; }
.cnt-contact-item { display: flex; align-items: flex-start; gap: 16px; }
.cnt-contact-icon {
    width: 48px; height: 48px; border-radius: 12px;
    background: var(--card-bg); border: 1px solid var(--border);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem; color: var(--accent); flex-shrink: 0;
}
.cnt-contact-text h4 { margin: 0 0 3px; font-size: 0.88rem; font-weight: 800; color: var(--text); text-transform: uppercase; letter-spacing: .06em; }
.cnt-contact-text a, .cnt-contact-text span { font-size: 0.9rem; color: var(--muted); text-decoration: none; }
.cnt-contact-text a:hover { color: var(--accent); }
.cnt-divider { height: 1px; background: var(--border); margin: 32px 0; }
.cnt-social-label { font-size: 0.7rem; font-weight: 800; text-transform: uppercase; letter-spacing: .18em; color: var(--muted); margin-bottom: 14px; }
.cnt-social-links { display: flex; gap: 10px; flex-wrap: wrap; }
.cnt-social-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 9px 16px; border-radius: 10px; border: 1px solid var(--border);
    font-size: 0.82rem; font-weight: 700; text-decoration: none;
    color: var(--text); background: var(--card-bg);
    transition: all 0.2s ease;
}
.cnt-social-btn:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,0.1); }
.cnt-social-btn.fb:hover { border-color:#1877F2; color:#1877F2; }
.cnt-social-btn.ig:hover { border-color:#E1306C; color:#E1306C; }
.cnt-social-btn.tt:hover { border-color:#00f2ea; color:#00f2ea; }
.cnt-social-btn.yt:hover { border-color:#FF0000; color:#FF0000; }
.cnt-social-btn.x:hover  { border-color:var(--text); }
.cnt-hours {
    margin-top: 32px;
    padding: 20px 22px;
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 14px;
}
.cnt-hours-label { font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: .15em; color: var(--muted); margin-bottom: 10px; }
.cnt-hours-item { display: flex; justify-content: space-between; font-size: 0.85rem; color: var(--text); padding: 5px 0; border-bottom: 1px solid var(--border); }
.cnt-hours-item:last-child { border-bottom: none; }
.cnt-hours-item span { color: var(--muted); }

/* ─── Formulario ─────────────────────────────────────────────────── */
.cnt-form-card {
    background: var(--card-bg);
    border: 1px solid var(--border);
    border-radius: 24px;
    padding: 40px 36px;
    position: sticky;
    top: 90px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.06);
}
.cnt-form-title { font-size: 1.2rem; font-weight: 900; color: var(--text); margin: 0 0 6px; }
.cnt-form-sub { font-size: 0.85rem; color: var(--muted); margin: 0 0 28px; }
.cnt-form-label {
    display: block; font-size: 0.72rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: .08em;
    color: var(--muted); margin-bottom: 6px;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}
.cnt-form-input, .cnt-form-select, .cnt-form-textarea {
    width: 100%; padding: 12px 14px;
    background: var(--bg); border: 1px solid var(--border);
    border-radius: 10px; color: var(--text);
    font-size: 0.95rem; outline: none;
    transition: border-color 0.2s ease;
    box-sizing: border-box; font-family: inherit;
}
.cnt-form-textarea { resize: vertical; min-height: 130px; }
.cnt-form-input:focus, .cnt-form-select:focus, .cnt-form-textarea:focus { border-color: var(--accent); }
.cnt-form-group { margin-bottom: 16px; display: flex; flex-direction: column; justify-content: flex-end; }
.cnt-form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; align-items: end; }
.cnt-form-btn {
    width: 100%; padding: 14px;
    background: var(--accent); color: #fff;
    border: none; border-radius: 12px;
    font-size: 0.95rem; font-weight: 800; letter-spacing: .04em; cursor: pointer;
    display: flex; align-items: center; justify-content: center; gap: 8px;
    margin-top: 8px; transition: all 0.25s ease;
}
.cnt-form-btn:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 8px 24px rgba(239,51,99,0.3); }
.cnt-form-btn:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }

/* ─── Profile Switcher ─────────────────────────────────────────────── */
.cnt-profile-toggle {
    display: flex;
    background: var(--bg);
    padding: 5px;
    border-radius: 14px;
    border: 1px solid var(--border);
    margin-bottom: 24px;
    gap: 6px;
}
.cnt-toggle-btn {
    flex: 1;
    padding: 10px 12px;
    border: 1px solid transparent;
    background: transparent;
    color: var(--muted);
    font-size: 0.84rem;
    font-weight: 800;
    border-radius: 10px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1);
    text-align: center;
}
.cnt-toggle-btn.active {
    background: var(--card-bg);
    color: var(--accent, #EF3363);
    box-shadow: 0 4px 14px rgba(0,0,0,0.1);
    border-color: var(--border);
}
.cnt-corp-box {
    display: none;
    background: rgba(239, 51, 99, 0.03);
    border: 1px solid rgba(239, 51, 99, 0.2);
    border-radius: 18px;
    padding: 22px 20px;
    margin-bottom: 22px;
    box-shadow: 0 4px 18px rgba(239, 51, 99, 0.05);
    animation: fadeInCorp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
}
@keyframes fadeInCorp {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.cnt-corp-title {
    font-size: 0.78rem;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: .12em;
    color: var(--accent, #EF3363);
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* ─── Toast ─────────────────────────────────────────────────────── */
.cnt-toast-msg {
    display: none; padding: 12px 16px; border-radius: 10px;
    margin-bottom: 20px; font-size: 0.88rem; font-weight: 600;
}

/* ─── Responsive ─────────────────────────────────────────────── */
@media (max-width: 900px) { .cnt-inner { grid-template-columns: 1fr; gap: 40px; } .cnt-form-card { position: static; } }
@media (max-width: 600px) { .cnt-hero { padding: 48px 20px 36px; } .cnt-main { padding: 40px 20px 64px; } .cnt-form-card { padding: 28px 20px; } .cnt-form-row { grid-template-columns: 1fr; } }
</style>

<div class="cnt-page">

<!-- ═══ HERO ════════════════════════════════════════════════════════ -->
<section class="cnt-hero">
    <div class="cnt-hero-inner">
        <div class="cnt-hero-eyebrow"><i class="bi bi-chat-heart-fill"></i> <?= htmlspecialchars($meta['eyebrow'] ?? 'Hablemos') ?></div>
        <h1 class="cnt-hero-title"><?= htmlspecialchars($meta['hero_title'] ?? 'Contáctanos') ?></h1>
        <p class="cnt-hero-sub"><?= htmlspecialchars($meta['hero_sub'] ?? '¿Quieres colaborar, tienes una propuesta, necesitas información o simplemente quieres saludar? Escríbenos, estamos aquí.') ?></p>
    </div>
</section>

<!-- ═══ MAIN ══════════════════════════════════════════════════════════ -->
<section class="cnt-main">
    <div class="cnt-inner">

        <!-- Info -->
        <div>
            <h2 class="cnt-info-title"><?= htmlspecialchars($meta['info_title'] ?? 'Estamos para ayudarte') ?></h2>
            <p class="cnt-info-sub"><?= htmlspecialchars($meta['info_sub'] ?? 'Ya sea para colaboraciones, publicidad, press kits o preguntas generales, nuestro equipo responde en menos de 24 horas.') ?></p>

            <ul class="cnt-contact-list">
                <li class="cnt-contact-item">
                    <div class="cnt-contact-icon"><i class="bi bi-envelope-fill"></i></div>
                    <div class="cnt-contact-text">
                        <h4>Correo general</h4>
                        <a href="mailto:<?= htmlspecialchars($meta['email_general'] ?? 'contacto@catink.com.mx') ?>"><?= htmlspecialchars($meta['email_general'] ?? 'contacto@catink.com.mx') ?></a>
                    </div>
                </li>
                <li class="cnt-contact-item">
                    <div class="cnt-contact-icon"><i class="bi bi-briefcase-fill"></i></div>
                    <div class="cnt-contact-text">
                        <h4>Publicidad y marcas</h4>
                        <a href="mailto:<?= htmlspecialchars($meta['email_publicidad'] ?? 'contacto@catink.com.mx') ?>"><?= htmlspecialchars($meta['email_publicidad'] ?? 'contacto@catink.com.mx') ?></a>
                    </div>
                </li>
                <li class="cnt-contact-item">
                    <div class="cnt-contact-icon"><i class="bi bi-geo-alt-fill"></i></div>
                    <div class="cnt-contact-text">
                        <h4>Ubicación</h4>
                        <span><?= htmlspecialchars($meta['ubicacion'] ?? 'Toluca de Lerdo, Estado de México, México') ?></span>
                    </div>
                </li>
            </ul>

            <div class="cnt-hours">
                <p class="cnt-hours-label"><i class="bi bi-clock-fill"></i> Horario de atención</p>
                <?php foreach($horario as $h): ?>
                <div class="cnt-hours-item"><?= htmlspecialchars($h['dia'] ?? '') ?> <span><?= htmlspecialchars($h['hora'] ?? '') ?></span></div>
                <?php endforeach; ?>
            </div>

            <div class="cnt-divider"></div>
            <p class="cnt-social-label">Síguenos en redes</p>
            <div class="cnt-social-links">
                <?php 
                require_once(__DIR__ . '/helpers/socialhelper.php');
                $cntSocials = getCatInkSocials(true);
                foreach ($cntSocials as $soc): 
                    $ic = $soc['icono'];
                    $isImg = !empty($soc['icono_img']) || (strpos($ic, 'http') === 0 || strpos($ic, 'data:image') === 0 || strpos($ic, '/') === 0);
                    $color = $soc['color'] ?: '#EF3363';
                ?>
                    <a href="<?= htmlspecialchars($soc['url']) ?>" target="_blank" rel="noopener" class="cnt-social-btn" style="border:1px solid rgba(255,255,255,0.1); border-radius:10px; padding:8px 12px; display:inline-flex; align-items:center; gap:8px; text-decoration:none; color:var(--text); font-weight:700; font-size:0.85rem; background:rgba(255,255,255,0.03); transition:all 0.2s;">
                        <?php if ($isImg): ?>
                            <img src="<?= htmlspecialchars($soc['icono_img'] ?: $ic) ?>" alt="" style="width:18px; height:18px; object-fit:contain;">
                        <?php else: ?>
                            <i class="bi <?= htmlspecialchars($ic) ?>" style="color:<?= htmlspecialchars($color) ?>;"></i>
                        <?php endif; ?>
                        <span><?= htmlspecialchars($soc['nombre']) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Formulario -->
        <div>
            <div class="cnt-form-card">
                <h3 class="cnt-form-title"><?= htmlspecialchars($meta['form_title'] ?? 'Envíanos un mensaje') ?></h3>
                <p class="cnt-form-sub"><?= htmlspecialchars($meta['form_sub'] ?? 'Responderemos a tu correo en menos de 24 horas hábiles.') ?></p>

                <!-- Profile Switcher -->
                <div class="cnt-profile-toggle">
                    <button type="button" class="cnt-toggle-btn active" id="btnPerfilPersona" data-profile="persona">
                        <i class="bi bi-person-fill"></i> Persona / Lector
                    </button>
                    <button type="button" class="cnt-toggle-btn" id="btnPerfilEmpresa" data-profile="empresa">
                        <i class="bi bi-building-fill"></i> Empresa / Marca
                    </button>
                </div>

                <div class="cnt-toast-msg" id="cntToast"></div>

                <form id="formContacto" novalidate>
                    <input type="hidden" name="tipo_contacto" id="cnt-tipo-contacto" value="persona">

                    <div class="cnt-form-row">
                        <div class="cnt-form-group">
                            <label class="cnt-form-label" for="cnt-nombre">Nombre de contacto *</label>
                            <input type="text" id="cnt-nombre" name="nombre" class="cnt-form-input" placeholder="Tu nombre" required>
                        </div>
                        <div class="cnt-form-group">
                            <label class="cnt-form-label" for="cnt-email">Email *</label>
                            <input type="email" id="cnt-email" name="email" class="cnt-form-input" placeholder="tu@correo.com" required>
                        </div>
                    </div>

                    <!-- Campos Corporativos para Empresas -->
                    <div class="cnt-corp-box" id="corporateFields">
                        <div class="cnt-corp-title">
                            <i class="bi bi-briefcase-fill"></i> Información Corporativa
                        </div>

                        <div class="cnt-form-row">
                            <div class="cnt-form-group">
                                <label class="cnt-form-label" for="cnt-empresa" title="Empresa o Marca *">Empresa o Marca *</label>
                                <input type="text" id="cnt-empresa" name="empresa" class="cnt-form-input" placeholder="ej. PlayStation, Crunchyroll...">
                            </div>
                            <div class="cnt-form-group">
                                <label class="cnt-form-label" for="cnt-cargo" title="Cargo / Puesto">Cargo / Puesto</label>
                                <input type="text" id="cnt-cargo" name="cargo" class="cnt-form-input" placeholder="ej. PR Manager, Mkt">
                            </div>
                        </div>

                        <div class="cnt-form-row">
                            <div class="cnt-form-group">
                                <label class="cnt-form-label" for="cnt-web" title="Sitio Web / Redes">Sitio Web / Redes</label>
                                <input type="url" id="cnt-web" name="sitio_web" class="cnt-form-input" placeholder="https://empresa.com">
                            </div>
                            <div class="cnt-form-group">
                                <label class="cnt-form-label" for="cnt-telefono" title="Teléfono / WhatsApp">Teléfono / WhatsApp</label>
                                <input type="tel" id="cnt-telefono" name="telefono" class="cnt-form-input" placeholder="+52 55 0000 0000">
                            </div>
                        </div>

                        <div class="cnt-form-group mb-0">
                            <label class="cnt-form-label" for="cnt-servicio" title="Interés Empresarial">Interés Empresarial</label>
                            <select id="cnt-servicio" name="servicio_interes" class="cnt-form-select">
                                <option value="Campaña Publicitaria (Banners / Display)">📣 Campaña Publicitaria (Banners / Display)</option>
                                <option value="Artículo Patrocinado / Reseña">📝 Artículo Patrocinado / Reseña</option>
                                <option value="Alianza Comercial / Patrocinio">🤝 Alianza Comercial / Patrocinio</option>
                                <option value="Envíos de Prensa / Press Kit">📰 Envíos de Prensa / Press Kit</option>
                                <option value="Otro acuerdo corporativo">💼 Otro acuerdo corporativo</option>
                            </select>
                        </div>
                    </div>

                    <div class="cnt-form-group">
                        <label class="cnt-form-label" for="cnt-asunto">Asunto principal</label>
                        <select id="cnt-asunto" name="asunto" class="cnt-form-select">
                            <option value="Colaboración">Colaboración o alianza</option>
                            <option value="Publicidad">Publicidad y marcas</option>
                            <option value="Prensa">Prensa / Press kit</option>
                            <option value="Empleo">Empleo o prácticas</option>
                            <option value="Consulta general">Consulta general</option>
                            <option value="Otro">Otro</option>
                        </select>
                    </div>

                    <div class="cnt-form-group">
                        <label class="cnt-form-label" for="cnt-mensaje">Mensaje *</label>
                        <textarea id="cnt-mensaje" name="mensaje" class="cnt-form-textarea" placeholder="Cuéntanos los detalles de tu propuesta..." required></textarea>
                    </div>

                    <button type="submit" class="cnt-form-btn" id="btnEnviarContacto">
                        <i class="bi bi-send-fill"></i> Enviar mensaje
                    </button>
                </form>
            </div>
        </div>

    </div>
</section>

</div>

<script>
(function() {
    const form = document.getElementById('formContacto');
    const toast = document.getElementById('cntToast');
    const btn = document.getElementById('btnEnviarContacto');

    const btnPersona = document.getElementById('btnPerfilPersona');
    const btnEmpresa = document.getElementById('btnPerfilEmpresa');
    const inputTipo = document.getElementById('cnt-tipo-contacto');
    const corpBox = document.getElementById('corporateFields');
    const selectAsunto = document.getElementById('cnt-asunto');

    function setProfile(profile) {
        if (profile === 'empresa') {
            btnEmpresa.classList.add('active');
            btnPersona.classList.remove('active');
            inputTipo.value = 'empresa';
            corpBox.style.display = 'block';
        } else {
            btnPersona.classList.add('active');
            btnEmpresa.classList.remove('active');
            inputTipo.value = 'persona';
            corpBox.style.display = 'none';
        }
    }

    btnPersona?.addEventListener('click', () => setProfile('persona'));
    btnEmpresa?.addEventListener('click', () => setProfile('empresa'));

    selectAsunto?.addEventListener('change', function() {
        if (this.value === 'Publicidad' || this.value === 'Prensa') {
            setProfile('empresa');
        }
    });

    function showToastMsg(msg, type) {
        toast.textContent = msg;
        toast.style.display = 'block';
        if (type === 'success') {
            toast.style.background = 'rgba(16,185,129,0.12)';
            toast.style.color = '#10b981';
            toast.style.border = '1px solid rgba(16,185,129,0.25)';
        } else {
            toast.style.background = 'rgba(239,51,99,0.1)';
            toast.style.color = '#EF3363';
            toast.style.border = '1px solid rgba(239,51,99,0.2)';
        }
        toast.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    if (form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            const nombre  = document.getElementById('cnt-nombre').value.trim();
            const email   = document.getElementById('cnt-email').value.trim();
            const mensaje = document.getElementById('cnt-mensaje').value.trim();
            const tipo    = inputTipo.value;
            const empresa = document.getElementById('cnt-empresa').value.trim();

            if (!nombre) { showToastMsg('Por favor ingresa tu nombre de contacto.', 'error'); return; }
            if (!email)  { showToastMsg('Por favor ingresa tu correo electrónico.', 'error'); return; }
            if (tipo === 'empresa' && !empresa) {
                showToastMsg('Por favor ingresa el nombre de la empresa o marca.', 'error');
                document.getElementById('cnt-empresa').focus();
                return;
            }
            if (!mensaje){ showToastMsg('Por favor escribe tu mensaje.', 'error'); return; }

            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Enviando...';

            const fd = new FormData(form);
            try {
                const res = await fetch(basePath + '/controllers/contacto_enviar.php', { method: 'POST', body: fd });
                const data = await res.json();
                if (data.success) {
                    showToastMsg('✓ ' + data.message, 'success');
                    form.reset();
                    setProfile('persona');
                } else {
                    showToastMsg('✕ ' + (data.error || 'Error al enviar. Intenta de nuevo.'), 'error');
                }
            } catch (err) {
                showToastMsg('✕ Error de conexión. Intenta de nuevo.', 'error');
            }

            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-send-fill"></i> Enviar mensaje';
        });
    }
})();
</script>

<?php include("./../layout/footer.php"); ?>