<?php
/**
 * Enlaces entre notas: ayudan al lector a seguir el tema y a Google a encontrar
 * las notas viejas, que dejaban de tener enlaces al salir de la portada.
 */
require_once(__DIR__ . '/urlhelper.php');
require_once(__DIR__ . '/cachehelper.php');

// Palabras que aparecen con mayúscula en los títulos pero no indican tema
const ENLACES_IGNORAR = [
    'a','al','ante','asi','con','como','cual','cuando','de','del','desde','donde','dos','el','en','es','esta','este','estos',
    'fue','ha','hoy','la','las','lo','los','mas','no','nuevo','nueva','o','para','pero','por','que','quien','se','segun','ser',
    'si','sin','sobre','son','su','sus','tras','tres','tu','un','una','uno','y','ya','yoona',
    'anime','cine','cines','consola','consolas','conclusion','critica','director','estrena','estreno','estrenos','fans','fecha',
    'jefe','jefa','juego','juegos','libro','llega','manga','muere','noticias','nuevas','oficial','opening','parte','pelicula',
    'peliculas','primer','primera','remake','reporte','reportan','resena','serie','series','teaser','temporada','trailer','version',
    'videojuego','videojuegos','video','ejecutivo','padre','gobierno','creador','premios','final','update','edition','direct','next',
    'enero','febrero','marzo','abril','mayo','junio','julio','agosto','septiembre','octubre','noviembre','diciembre','navidad','ano',
    'america','mexico','cdmx','ee','uu','eeuu','japon','paris','andes','peru','mundo','dia',
    'netflix','hbo','max','steam','crunchyroll','pc','ia','ceo','tv','dlc','imax','rpg','rtx','ti','kg','oscar','warner','bros','vulture',
    'god','cliff','code','the','of','and','to','in','be','you','would','like','an','it','will','our','love','with','up','this','way','wrong','use','as',
    'star','man','mega','legend','leyenda','game','awards','war','wars','rey','party','path','city','night','stories','real','super',
    'crimson','hearts','online','chapter','beyond','company','red','black','ii','iii','iv','vi','vii','viii','xiv','vs','x','f','re',
    'jr','mx','magic','sword','master','angels','sky','horizon','jack','matt','adam','scott','tom','robert','kevin','emma','james','makoto',
];

// Sagas que se nombran de varias formas en los títulos
const ENLACES_SAGAS = [
    'doomsday' => 'avengers', 'russo' => 'avengers', 'feige' => 'avengers', 'dunesday' => 'avengers', 'secret' => 'avengers',
    'gollum' => 'anillos', 'aslan' => 'narnia', 'atreides' => 'duna', 'draconia' => 'potter', 'hogwarts' => 'potter', 'watson' => 'potter',
    'gta' => 'gta', 'rockstar' => 'gta', 'kratos' => 'godofwar', '007' => 'bond', 'interactive' => 'bond',
    'mandalorian' => 'starwars', 'grogu' => 'starwars', 'starfighter' => 'starwars', 'kotor' => 'starwars', 'galaxia' => 'starwars',
    'boruto' => 'naruto', 'kishimoto' => 'naruto', 'ado' => 'ado', 'playstation' => 'sony', 'xbox' => 'xbox', 'halo' => 'xbox',
    'babymetal' => 'musicajp', 'miku' => 'musicajp', 'yoasobi' => 'musicajp',
];

const ENLACES_FRASES = [
    'star wars' => 'starwars', 'god of war' => 'godofwar', 'one piece' => 'onepiece', 'resident evil' => 'residentevil',
    'red dead' => 'gta', 'elden ring' => 'fromsoftware', 'sekiro' => 'fromsoftware', 'armored core' => 'fromsoftware',
    'final fantasy' => 'finalfantasy', 'kingdom hearts' => 'kingdomhearts', 'demon slayer' => 'demonslayer', 'scary movie' => 'scarymovie',
    'stranger than heaven' => 'rgg', 'like a dragon' => 'rgg', 'hollow knight' => 'silksong', 'cliff booth' => 'cliffbooth',
    'mas alla de la sociedad' => 'sociedad', 'leyenda de zelda' => 'zelda', 'legend of zelda' => 'zelda', 'leyend of zelda' => 'zelda',
    'live action' => 'liveaction', 'estrenos' => 'calendario', 'vampire survivors' => 'poncle', 'vampire party' => 'poncle',
    'manzana y cebolla' => 'hannabarbera', 'until dawn' => 'untildawn', 'diarios de la boticaria' => 'boticaria',
    'hombre lobo' => 'werwulf', 'jackson' => 'jackson', 'persona' => 'personasaga',
];

function normalizarTitulo(string $t): string {
    $t = strtr(mb_strtolower($t, 'UTF-8'), ['á'=>'a','é'=>'e','í'=>'i','ó'=>'o','ú'=>'u','ü'=>'u','ñ'=>'n','ä'=>'a']);
    return trim(preg_replace('/[^a-z0-9]+/', ' ', $t));
}

/** Nombres propios y sagas que identifican el tema de un título. */
function temasDeTitulo(string $titulo): array {
    $temas = [];
    $plano = ' ' . normalizarTitulo($titulo) . ' ';
    foreach (ENLACES_FRASES as $frase => $tema) {
        // "Persona" solo cuenta como saga si va seguida de un número
        if ($frase === 'persona' ? preg_match('/ persona \d /', $plano) : strpos($plano, " $frase ") !== false) $temas[$tema] = true;
    }
    preg_match_all('/[\p{L}\p{N}]+/u', $titulo, $m);
    foreach ($m[0] as $palabra) {
        $n = normalizarTitulo($palabra);
        if (isset(ENLACES_SAGAS[$n])) { $temas[ENLACES_SAGAS[$n]] = true; continue; }
        if (strlen($n) < 3 || ctype_digit($n) || in_array($n, ENLACES_IGNORAR, true)) continue;
        if (preg_match('/^\p{Lu}/u', $palabra)) $temas[$n] = true;
    }
    return array_keys($temas);
}

/**
 * Notas publicadas ya relacionadas entre sí (caché: 10 min).
 * [id => ['url','titulo','rel' => [ids], 'cat' => [ids], 'anterior' => id|null, 'siguiente' => id|null]]
 */
function mapaEnlaces(array $filas): array {
    $temas = []; $porTema = []; $porCat = []; $mapa = [];
    foreach ($filas as $pos => $f) {
        $id = (int)$f['id'];
        $temas[$id] = temasDeTitulo($f['titulo']);
        foreach ($temas[$id] as $t) $porTema[$t][] = $id;
        $f['cat'] = trim(explode(',', (string)($f['categorias'] ?? ''))[0]);
        $porCat[$f['cat']][] = $id;
        $filas[$pos] = $f;
    }
    $orden = array_map(function ($f) { return (int)$f['id']; }, $filas);
    $posicion = array_flip($orden);
    foreach ($filas as $pos => $f) {
        $id = (int)$f['id'];
        $puntos = [];
        foreach ($temas[$id] as $t) {
            // Un tema repetido en decenas de notas dice poco; uno raro dice mucho
            foreach ($porTema[$t] as $otra) {
                if ($otra !== $id) $puntos[$otra] = ($puntos[$otra] ?? 0) + 1 / sqrt(count($porTema[$t]));
            }
        }
        $rel = array_keys($puntos);
        usort($rel, function ($a, $b) use ($puntos, $posicion, $pos) {
            return [$puntos[$b], abs($posicion[$a] - $pos)] <=> [$puntos[$a], abs($posicion[$b] - $pos)];
        });
        // Vecinas de la misma categoría: así las notas sin saga también se enlazan
        $misma = $porCat[$f['cat']]; $i = array_search($id, $misma, true); $n = count($misma); $cat = [];
        for ($d = 1; $d < $n && count($cat) < 6; $d++) $cat[] = $misma[($i + $d) % $n];
        $mapa[$id] = [
            'url' => newsUrlFromRow($f), 'titulo' => $f['titulo'],
            'rel' => array_slice($rel, 0, 4), 'cat' => $cat,
            'anterior' => $orden[$pos + 1] ?? null, 'siguiente' => $orden[$pos - 1] ?? null,
        ];
    }
    return $mapa;
}

function obtenerMapaEnlaces(mysqli $con): array {
    $mapa = get_cache('mapa_enlaces_v1', 600);
    if (is_array($mapa)) return $mapa;
    $res = $con->query("
        SELECT n.id, n.slug, n.titulo, GROUP_CONCAT(c.nombre ORDER BY nc.orden ASC SEPARATOR ',') AS categorias
        FROM noticias n
        LEFT JOIN noticia_categoria nc ON n.id = nc.noticia_id
        LEFT JOIN categorias c ON nc.categoria_id = c.id_c
        WHERE n.eliminado_en IS NULL AND n.fecha_publicacion <= NOW()
        GROUP BY n.id ORDER BY n.fecha_publicacion DESC, n.id DESC");
    if (!$res) return [];
    $mapa = mapaEnlaces($res->fetch_all(MYSQLI_ASSOC));
    if ($mapa) set_cache('mapa_enlaces_v1', $mapa);
    return $mapa;
}

/** Inserta "Te puede interesar" en el texto, entre párrafos y nunca dentro de una lista o tabla. */
function insertarRelacionadas(string $html, array $mapa, int $id): string {
    if (empty($mapa[$id])) return $html;
    $ids = array_slice(array_unique(array_merge($mapa[$id]['rel'], $mapa[$id]['cat'])), 0, 12);
    $lis = '';
    $puestas = 0;
    foreach ($ids as $otra) {
        // No repetir una nota que el autor ya enlazó a mano
        if (!isset($mapa[$otra]) || $otra === $id || strpos($html, $mapa[$otra]['url'] . '"') !== false) continue;
        $lis .= '<li><a href="' . htmlspecialchars($mapa[$otra]['url']) . '">' . htmlspecialchars($mapa[$otra]['titulo']) . '</a></li>';
        if (++$puestas === 3) break;
    }
    if ($lis === '') return $html;
    $bloque = '<aside class="nota-relacionadas"><strong>Te puede interesar</strong><ul>' . $lis . '</ul></aside>';

    $partes = explode('</p>', $html);
    $total = count($partes) - 1;
    $desde = max(1, (int)ceil($total * 0.35));
    $abiertas = 0; $elegida = null; $acumulado = '';
    for ($i = 0; $i < $total; $i++) {
        $acumulado = $partes[$i];
        $abiertas += preg_match_all('/<(ul|ol|table|figure|blockquote|div|details)\b/i', $acumulado)
                   - preg_match_all('/<\/(ul|ol|table|figure|blockquote|div|details)>/i', $acumulado);
        if ($i + 1 < $desde || $abiertas > 0) continue;
        if ($elegida === null) $elegida = $i;
        // Mejor justo antes de un subtítulo
        if (preg_match('/^\s*<h[23]\b/i', $partes[$i + 1])) { $elegida = $i; break; }
        if ($i - $elegida >= 5) break;
    }
    if ($elegida === null) return $html . $bloque;
    $partes[$elegida + 1] = $bloque . $partes[$elegida + 1];
    return implode('</p>', $partes);
}

/** Navegación a la nota anterior y siguiente: garantiza que ninguna quede sin enlaces. */
function navegacionNotas(array $mapa, int $id): string {
    if (empty($mapa[$id])) return '';
    $html = '';
    foreach (['anterior' => '&larr; Nota anterior', 'siguiente' => 'Nota siguiente &rarr;'] as $lado => $texto) {
        $otra = $mapa[$id][$lado];
        if ($otra === null || !isset($mapa[$otra])) continue;
        $html .= '<a class="nota-nav-' . $lado . '" href="' . htmlspecialchars($mapa[$otra]['url']) . '"><small>' . $texto . '</small><span>'
               . htmlspecialchars($mapa[$otra]['titulo']) . '</span></a>';
    }
    return $html === '' ? '' : '<nav class="nota-nav" aria-label="Más notas">' . $html . '</nav>';
}

/** Dirección actual de una nota cuyo título (y por tanto su enlace) cambió, o null. */
function buscarSlugAnterior(mysqli $con, string $slug): ?string {
    if (!preg_match('/^[a-z0-9-]{8,}$/', $slug)) return null;
    $slugs = get_cache('slugs_anteriores_v1', 600);
    if (!is_array($slugs)) {
        $slugs = [];
        $res = $con->query("
            SELECT DISTINCT h.titulo, n.id, n.slug FROM historial_ediciones_noticias h
            JOIN noticias n ON n.id = h.noticia_id
            WHERE n.eliminado_en IS NULL AND n.fecha_publicacion <= NOW()");
        if (!$res) return null;
        while ($f = $res->fetch_assoc()) {
            $viejo = generateSlug($f['titulo']);
            if ($viejo !== '' && $viejo !== $f['slug']) $slugs[$viejo] = newsUrlFromRow($f);
        }
        set_cache('slugs_anteriores_v1', $slugs);
    }
    return $slugs[$slug] ?? null;
}
