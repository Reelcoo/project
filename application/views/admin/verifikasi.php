<!doctype html>
<html>
<head>
<title>Verifikasi Pembayaran</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>

<div class="wrap">
<section>

<h2>Verifikasi Pesanan</h2>

<table>
<tr>
  <th>ID</th>
  <th>Nama</th>
  <th>Total</th>
  <th>Aksi</th>
</tr>

<?php foreach($pesanan as $r): ?>
<tr>
  <td><?= $r->id ?></td>
  <td><?= $r->nama ?></td>
  <td>Rp <?= number_format($r->total_harga,0,',','.') ?></td>
  <td>
    <a class="btn btn-add"
       href="<?= site_url('admin/set_status/'.$r->id.'/Lunas') ?>">
       Setujui
    </a>

    <a class="btn btn-delete"
       href="<?= site_url('admin/set_status/'.$r->id.'/Ditolak') ?>">
       Tolak
    </a>
  </td>
</tr>
<?php endforeach ?>

</table>

</section>
</div>

</body>
</html>
