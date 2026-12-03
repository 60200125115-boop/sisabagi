<?php
require_once 'src/TawaranRepository.php';
require_once 'src/PemesananService.php';
$repo = new TawaranRepository();
$t = $repo->cari((int)($_GET['id'] ?? $_POST['id'] ?? 0));
$pesan = ''; $hasil = null;
if ($t && $_SERVER['REQUEST_METHOD'] === 'POST') {
    try { $hasil = (new PemesananService())->pesan($t->getId(), $_POST['nama'] ?? '', (int)($_POST['porsi'] ?? 0)); $t = $repo->cari($t->getId()); }
    catch (Throwable $e) { $pesan = $e->getMessage(); }
}
include 'header.php';
if (!$t) { echo '<p>Tawaran tidak ditemukan.</p></main></body></html>'; exit; }
?>
<h2>Pesan: <?= h($t->getNamaMakanan()) ?></h2>
<?php if ($pesan): ?><div class="pesan err"><?= h($pesan) ?></div><?php endif; ?>
<?php if ($hasil): ?>
  <div class="card">
    <div class="pesan ok">Pemesanan berhasil! Tunjukkan kode ini ke penjual di <?= h($t->getLokasi()) ?>.</div>
    <div class="kode"><?= h($hasil->getKodePengambilan()) ?></div>
    <p>Pemesan: <?= h($hasil->getNamaPemesan()) ?> &middot; <?= $hasil->getJumlahPorsi() ?> porsi. Pembayaran tunai/transfer langsung di lokasi.</p>
    <a class="btn" href="index.php">Kembali ke Daftar</a>
  </div>
<?php else: ?>
  <form method="post" class="card">
    <input type="hidden" name="id" value="<?= $t->getId() ?>">
    <p><?= h($t->getNamaPenjual()) ?> &middot; <?= h($t->getLokasi()) ?><br>
       Rp<?= number_format($t->getHargaSurplus(), 0, ',', '.') ?> &middot; sisa <b><?= $t->getSisaPorsi() ?></b> porsi</p>
    <label>Nama Anda</label><input name="nama" required>
    <label>Jumlah Porsi</label><input type="number" name="porsi" min="1" max="<?= max(1, $t->getSisaPorsi()) ?>" value="1" required>
    <button type="submit">Pesan Sekarang</button>
  </form>
<?php endif; ?>
</main></body></html>
