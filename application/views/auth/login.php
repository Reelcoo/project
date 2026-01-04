<!doctype html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="<?= base_url('public/css/style.css') ?>">
</head>
<body>

<div class="wrap">
<section style="max-width:400px;margin:auto">
<h2>Login</h2>

<?php if(!empty($err)) echo "<p>$err</p>"; ?>

<form method="post">
<input name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button>Login</button>
</form>

<p>
Belum punya akun?
<a href="<?= site_url('auth/register') ?>">Daftar</a>
</p>

</section>
</div>

</body>
</html>
