<?php
/**
 * Datos para Google Discover y para compartir en redes: imagen grande 16:9
 * y marcado de artículo (JSON-LD).
 */
require_once(__DIR__ . '/urlhelper.php');

/** Ruta física de una imagen guardada en BD, o null si el archivo no existe. */
function rutaFisicaImagen(string $path): ?string {
    if ($path === '' || strpos($path, '..') !== false || strpos($path, 'http') === 0) return null;
    $raiz = dirname(__DIR__, 2);
    // Los uploads viven en la carpeta pública o un nivel arriba (ver serve-image.php)
    foreach ([$raiz . '/' . $path, dirname($raiz) . '/' . $path] as $ruta) {
        if (is_file($ruta)) return $ruta;
    }
    return null;
}

/**
 * Imágenes utilizables de una nota, la mejor primero. Discover pide al menos
 * 1200 px de ancho y formato 16:9; los banners alargados quedan al final.
 * Cada elemento: ['url' => absoluta, 'ancho' => int, 'alto' => int]
 */
function imagenesDiscover(array $noticia): array {
    $lista = [];
    foreach (['crop1', 'crop3', 'crop2', 'crop4'] as $campo) {
        $ruta = (string)($noticia[$campo] ?? '');
        $archivo = rutaFisicaImagen($ruta);
        $medidas = $archivo ? @getimagesize($archivo) : false;
        if (!$medidas || $medidas[0] < 1 || $medidas[1] < 1) continue;
        $url = imageUrl($ruta);
        if (strpos($url, 'http') !== 0) {
            $url = siteUrl() . substr($url, strlen(basePath()));
        }
        $proporcion = $medidas[0] / $medidas[1];
        $lista[$url] = [
            'url' => $url,
            'ancho' => $medidas[0],
            'alto' => $medidas[1],
            'puntos' => ($proporcion >= 1.6 && $proporcion <= 1.95 ? 2 : 0) + ($medidas[0] >= 1200 ? 1 : 0),
        ];
    }
    $lista = array_values($lista);
    usort($lista, function ($a, $b) { return $b['puntos'] <=> $a['puntos']; });
    return $lista;
}

/** Marcado de artículo para el <head> de una nota. */
function articuloJsonLd(array $noticia, array $imagenes, string $url, ?string $editada): array {
    $publicada = strtotime($noticia['fecha_publicacion']);
    $modificada = $editada ? max($publicada, strtotime($editada)) : $publicada;
    $datos = [
        '@context' => 'https://schema.org',
        '@type' => ($noticia['tipo_publicacion'] ?? '') === 'review' ? 'Article' : 'NewsArticle',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
        'headline' => $noticia['titulo'],
        'description' => $noticia['descripcion'] ?? '',
        'datePublished' => date('c', $publicada),
        'dateModified' => date('c', $modificada),
        'inLanguage' => 'es-MX',
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'CatInk',
            'url' => siteUrl() . '/',
            'logo' => ['@type' => 'ImageObject', 'url' => siteUrl() . '/img/catink-icon.png', 'width' => 800, 'height' => 800],
        ],
    ];
    if (!empty($noticia['autor_nombre'])) {
        $datos['author'] = [
            '@type' => 'Person',
            'name' => $noticia['autor_nombre'],
            'url' => siteUrl() . '/autor/' . intval($noticia['autor_id']),
        ];
    }
    if ($imagenes) {
        $datos['image'] = array_map(function ($i) {
            return ['@type' => 'ImageObject', 'url' => $i['url'], 'width' => $i['ancho'], 'height' => $i['alto']];
        }, $imagenes);
    }
    return $datos;
}
