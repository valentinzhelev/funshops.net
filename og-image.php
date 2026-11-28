<?php
/* =============================================================
   Снимка за споделяне (og:image) — сочи към изображението, зададено
   в админ панела (Изображения → „Снимка при споделяне“). Така мета
   таговете във всички страници остават едни и същи и не се променят.
   ============================================================= */
ini_set('display_errors', '0');
require_once __DIR__ . '/admin/lib.php';

$states = media_all_states();
$src = $states['social.cover']['src'] ?? '';
$full = $src !== '' ? resolve_image_path($src) : null;
if (!$full) {
    http_response_code(404);
    exit;
}
$info = @getimagesize($full);
$mime = ($info && !empty($info['mime'])) ? $info['mime'] : 'image/png';
header('Content-Type: ' . $mime);
header('Content-Length: ' . filesize($full));
header('Cache-Control: public, max-age=300');
readfile($full);
