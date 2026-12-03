<?php
require_once 'src/TawaranRepository.php';
include 'header.php';
$tawaranList = (new TawaranRepository())->ambilAktif();
?>
<h2>Makanan Surplus Tersedia</h2>
<?php if (!$tawaranList): ?><p>Belum ada tawaran aktif saat ini.</p><?php endif; ?>
<div class="grid">
<?php foreach ($tawaranList as $t): ?>
  <div class="card">
    <h3><?= h($t->getNamaMakanan()) ?></h3>
    <div><?= h($t->getNamaPenjual()) ?> &middot; <?= h($t->getLokasi()) ?></div>
    <p><?= h($t->getDeskripsi()) ?></p>
    <div class="harga"><s>Rp<?= number_format($t->getHargaAsli(), 0, ',', '.') ?></s> <b>Rp<?= number_format($t->getHargaSurplus(), 0, ',', '.') ?></b></div>
    <div>Sisa <b><?= $t->getSisaPorsi() ?></b> porsi &middot; <?= $t->hitungSisaWaktu() ?> menit lagi</div>
    <a class="btn" href="pesan.php?id=<?= $t->getId() ?>">Pesan</a>
  </div>
<?php endforeach; ?>
</div>
</main></body></html>
