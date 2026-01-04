<!doctype html>
<html>
<head>
<title>Pemesanan Wisata</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">

<script>
// hitung total harga realtime
function hitungTotal(){
  const tipe = document.getElementById('tipe').value;
  const jumlah = parseInt(document.getElementById('jumlah').value) || 0;

  let harga = 0;
  if(tipe === 'Domestik'){
    harga = <?= $d->harga_domestik ?>;
  }else{
    harga = <?= $d->harga_mancanegara ?>;
  }

  const total = harga * jumlah;
  document.getElementById('total').innerText =
    jumlah ? 'Total Harga: Rp ' + total.toLocaleString('id-ID') : '';
}
</script>
</head>

<body>
<div class="wrap">
<section>

<h2><?= $d->nama ?></h2>

<!-- DESKRIPSI -->
<p><?= nl2br($d->deskripsi) ?></p>

<!-- INFORMASI HARGA -->
<div style="margin-bottom:15px">
  <b>Harga Tiket:</b><br>
  Domestik: Rp <?= number_format($d->harga_domestik,0,',','.') ?><br>
  Mancanegara: Rp <?= number_format($d->harga_mancanegara,0,',','.') ?><br>
  <br>
  <b>Parkir:</b><br>
  Motor: Rp <?= number_format($d->parkir_motor,0,',','.') ?><br>
  Mobil: Rp <?= number_format($d->parkir_mobil,0,',','.') ?>
</div>

<hr style="margin:15px 0">

<!-- FORM PEMESANAN -->
<form method="post">

<input name="nama" placeholder="Nama Pemesan" required>
<input name="no_hp" placeholder="No HP" required>

<input type="number" id="jumlah" name="jumlah"
       placeholder="Jumlah Tiket" min="1"
       required oninput="hitungTotal()">

<select id="tipe" name="tipe" onchange="hitungTotal()">
  <option value="Domestik">Domestik</option>
  <option value="Mancanegara">Mancanegara</option>
</select>

<select name="metode">
  <option>BCA</option>
  <option>DANA</option>
  <option>OVO</option>
  <option>GoPay</option>
</select>

<!-- TOTAL HARGA -->
<div id="total"
     style="margin:10px 0;font-weight:bold;color:#2dd4bf">
</div>

<button class="btn btn-add">Pesan Sekarang</button>

</form>

</section>
</div>
</body>
</html>
