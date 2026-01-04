<!doctype html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>

<div class="wrap">
<section style="max-width:400px;margin:auto">
<h2>Register</h2>

<form method="post">
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button>Daftar</button>
</form>

<p>
<a href="<?= site_url('auth/login') ?>">Kembali ke Login</a>
</p>

</section>
</div>

</body>
</html>
