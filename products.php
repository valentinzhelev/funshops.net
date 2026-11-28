<?php
/* =============================================================
   Публичен API — списък продукти (поправя липсващи ID при нужда)
   ============================================================= */
require_once __DIR__ . '/admin/lib.php';
ensure_data_files();

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$products = read_products();
if (repair_products_invalid_ids($products)) {
    write_products($products);
}

foreach ($products as $i => $p) {
    /* галерия: videos[] е основното поле; старото video се пази за съвместимост */
    $vlist = product_video_list($p);
    $products[$i]['videos'] = $vlist;
    if ($vlist && empty($p['video'])) $products[$i]['video'] = $vlist[0];
    if (empty($products[$i]['video'])) continue;
    $p['video'] = $products[$i]['video'];
    $full = resolve_image_path((string)$p['video']);
    if (!$full || !is_file($full)) continue;
    $mtime = (int)filemtime($full);
    $stored = (int)($p['video_ts'] ?? 0);
    if ($mtime > $stored) {
        $products[$i]['video_ts'] = $mtime;
    } elseif ($stored > 0) {
        $products[$i]['video_ts'] = $stored;
    } else {
        $products[$i]['video_ts'] = $mtime;
    }
}

echo json_encode($products, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
