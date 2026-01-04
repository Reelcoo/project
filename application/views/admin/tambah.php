<!doctype html>
<html>
<head>
<title>Tambah Wisata</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>

<div class="wrap">
<section>

<h2>Tambah Destinasi Wisata</h2>

<form method="post" enctype="multipart/form-data">

<input name="nama" placeholder="Nama Wisata" required>
<input name="lokasi" placeholder="Lokasi" required>
<input name="kategori" placeholder="Kategori" required>

<textarea name="deskripsi" placeholder="Deskripsi"></textarea>

<input type="file" name="gambar" required>

<input type="number" name="hd" placeholder="Harga Domestik" required>
<input type="number" name="hm" placeholder="Harga Mancanegara" required>
<input type="number" name="pm" placeholder="Parkir Motor" required>
<input type="number" name="pb" placeholder="Parkir Mobil" required>

<button class="btn btn-add">Simpan</button>

</form>

</section>
</div>

</body>
</html>
