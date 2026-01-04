<!doctype html>
<html>
<head>
<title>Edit Wisata</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>
<div class="wrap">
<section>

<h2>Edit Destinasi</h2>

<form method="post" enctype="multipart/form-data">
<input name="nama" value="<?= $d->nama ?>" required>
<input name="lokasi" value="<?= $d->lokasi ?>" required>
<input name="kategori" value="<?= $d->kategori ?>" required>
<textarea name="deskripsi"><?= $d->deskripsi ?></textarea>

<input type="file" name="gambar">

<input type="number" name="hd" value="<?= $d->harga_domestik ?>" required>
<input type="number" name="hm" value="<?= $d->harga_mancanegara ?>" required>
<input type="number" name="pm" value="<?= $d->parkir_motor ?>" required>
<input type="number" name="pb" value="<?= $d->parkir_mobil ?>" required>

<button class="btn btn-edit">Update</button>
</form>

</section>
</div>
</body>
</html>
