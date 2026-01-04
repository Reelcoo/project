<!doctype html>
<html>
<head>
<title>Status Pembayaran</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>
<div class="wrap">
<section>

<h2>Cek Status Pembayaran</h2>

<?php if($this->input->get('pesan')=='sukses'): ?>
<div style="background:#0f766e;padding:15px;border-radius:8px;color:white">
<b>Pesanan berhasil</b><br>
Silakan bayar ke:<br>
<b><?= $no_pembayaran ?></b>
</div>
<?php endif; ?>

<form method="post">
<input name="cari" placeholder="ID / Nama / No HP" required>
<button>Cari</button>
</form>

<?php if(!empty($hasil)): ?>
<table>
<tr><th>ID</th><th>Nama</th><th>Total</th><th>Status</th></tr>
<?php foreach($hasil as $r):
$st = $r->status ?? 'Menunggu'; ?>
<tr>
<td><?= $r->id ?></td>
<td><?= $r->nama ?></td>
<td>Rp <?= number_format($r->total_harga,0,',','.') ?></td>
<td class="status <?= strtolower($st) ?>"><?= $st ?></td>
</tr>
<?php endforeach ?>
</table>
<?php endif; ?>

</section>
</div>
</body>
</html>
