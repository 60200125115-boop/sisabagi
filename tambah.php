<?php
require_once 'src/TawaranRepository.php';
$pesan = ''; $ok = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $t = new TawaranMakanan(trim($_POST['nama_penjual']), trim($_POST['lokasi']), trim($_POST['nama_makanan']),
            trim($_POST['deskripsi']), (float)$_POST['harga_asli'], (float)$_POST['harga_surplus'],
            (int)$_POST['jumlah_porsi'], date('Y-m-d H:i:s', strtotime($_POST['batas_waktu'])));
        (new TawaranRepository())->simpan($t);
        $pesan = 'Tawaran berhasil diunggah!'; $ok = true;
    } catch (Throwable $e) { $pesan = $e->getMessage(); }
}
include 'header.php';
?>
<h2>Unggah Makanan Surplus</h2>
<?php if ($pesan): ?><div class="pesan <?= $ok ? 'ok' : 'err' ?>"><?= h($pesan) ?></div><?php endif; ?>
<form method="post" class="card">
  <label>Nama Penjual</label><input name="nama_penjual" required>
  <label>Lokasi Pengambilan</label><input name="lokasi" required>
  <label>Nama Makanan</label><input name="nama_makanan" required>
  <label>Deskripsi</label><textarea name="deskripsi" rows="2"></textarea>
  <label>Harga Asli (Rp)</label><input type="number" name="harga_asli" min="0" required>
  <label>Harga Surplus (Rp)</label><input type="number" name="harga_surplus" min="0" required>
  <label>Jumlah Porsi</label><input type="number" name="jumlah_porsi" min="1" required>
  <label>Batas Waktu Pengambilan</label><input type="datetime-local" name="batas_waktu" required>
  <button type="submit">Unggah</button>
</form>
</main></body></html>
