<!doctype html>
<html>
<head>
<title>Jelajah Wisata</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>
<div class="wrap">

<header>
<h1>Jelajah Wisata</h1>

<nav>
  <a href="<?= site_url('wisata') ?>">Beranda</a>
  <a href="<?= site_url('status') ?>">Cek Status</a>

  <!-- SEARCH -->
  <form method="get" action="<?= site_url('wisata') ?>" style="display:inline-flex;gap:6px">
    <input type="text" name="q" placeholder="Cari wisata..."
           value="<?= $this->input->get('q') ?>">
    <button class="btn btn-add" type="submit">Cari</button>
  </form>

  <?php if($this->session->userdata('role')=='admin'): ?>
    <a href="<?= site_url('admin/verifikasi') ?>">Verifikasi</a>
    <a href="<?= site_url('admin/tambah') ?>">+ Wisata</a>
  <?php endif; ?>

  <a href="<?= site_url('auth/logout') ?>">Logout</a>
</nav>
</header>

<section class="grid">
<?php if(empty($destinasi)): ?>
  <p>Tidak ada destinasi ditemukan.</p>
<?php endif; ?>

<?php foreach($destinasi as $d): ?>
<div class="card"
     style="background-image:url('<?= base_url('public/img/'.$d->gambar) ?>')">

  <div class="content">
    <b><?= $d->nama ?></b><br>
    <span><?= $d->lokasi ?> • <?= $d->kategori ?></span>

    <div class="admin-actions">
    <?php if($this->session->userdata('role')=='admin'): ?>
      <a class="btn btn-edit"
         href="<?= site_url('admin/edit/'.$d->id) ?>">Edit</a>

      <a class="btn btn-delete"
         href="<?= site_url('admin/hapus/'.$d->id) ?>"
         onclick="return confirm('Hapus wisata?')">Hapus</a>
    <?php else: ?>
      <a class="btn btn-add"
         href="<?= site_url('wisata/pesan/'.$d->id) ?>">Pesan</a>
    <?php endif; ?>
    </div>

  </div>
</div>
<?php endforeach ?>
</section>

</div>
</body>
</html>
