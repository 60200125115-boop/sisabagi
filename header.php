<?php function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); } ?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>SisaBagi</title>
<style>
 *{box-sizing:border-box} body{font-family:system-ui,Arial,sans-serif;margin:0;background:#f4f7f2;color:#1f2d1f}
 header{background:#2e7d32;color:#fff;padding:14px 20px;display:flex;gap:16px;align-items:center;flex-wrap:wrap}
 header a{color:#fff;text-decoration:none;font-weight:600} header h1{margin:0;font-size:20px;flex:1}
 main{max-width:900px;margin:20px auto;padding:0 16px}
 .grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:14px}
 .card{background:#fff;border-radius:10px;padding:16px;box-shadow:0 1px 4px rgba(0,0,0,.1)}
 .card h3{margin:0 0 6px} .harga s{color:#888} .harga b{color:#2e7d32;font-size:18px;margin-left:6px}
 label{display:block;margin:10px 0 4px;font-weight:600} input,textarea{width:100%;padding:9px;border:1px solid #bbb;border-radius:6px;font:inherit}
 button,.btn{background:#2e7d32;color:#fff;border:0;padding:10px 16px;border-radius:6px;cursor:pointer;text-decoration:none;display:inline-block;margin-top:12px;font:inherit}
 .pesan{padding:12px;border-radius:8px;margin-bottom:14px} .ok{background:#dff3e0} .err{background:#fde2e2}
 .kode{font-size:36px;font-weight:800;letter-spacing:2px;color:#2e7d32;text-align:center;margin:10px 0}
</style></head><body>
<header><h1>SisaBagi</h1><a href="index.php">Daftar Tawaran</a><a href="tambah.php">+ Unggah Makanan</a></header>
<main>
