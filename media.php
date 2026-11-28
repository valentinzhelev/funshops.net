<?php
/* =============================================================
   Публичен скрипт — кои изображения са зададени от админ панела.
   Зарежда се синхронно в <head>, за да няма премигване на старо лого/банер.
   Без качени изображения връща оригиналните пътища от admin/media-slots.json.
   ============================================================= */
ini_set('display_errors', '0');
header('Content-Type: application/javascript; charset=utf-8');
header('Cache-Control: no-cache, must-revalidate');

try {
    require_once __DIR__ . '/admin/lib.php';
    $map = media_public_map();
    echo 'window.SHOP_MEDIA=' . json_encode(['slots' => $map], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) . ';';
} catch (Throwable $e) {
    echo 'window.SHOP_MEDIA=null;';
}
