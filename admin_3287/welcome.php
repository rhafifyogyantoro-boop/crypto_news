<!--Rhafif Yogiantoro (24.12.3287)-->


<?php
session_start();
if(isset($_SESSION['username'])) { ?>
<h2>Control Panel</h2>
<p>Selamat Datang
"<?php echo $_SESSION['username']; ?>".Klik <a href="login1.php">
disini</a> untuk logout.</p>
<?php
echo "<p algin=center> Berikut ini adalah menu navigasi anda</p>";
echo "<p algin=center><a href='halamanberita.php'> Halaman Berita </a>";

} else { ?>
<h2>Maaf...</h2>
<p>Anda tidak berhak mengakses halaman ini. Silakan <a href=
"login1.php">Login </a> terlebih dahulu.</p>
<?php } ?>