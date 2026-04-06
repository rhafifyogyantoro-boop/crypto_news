<?php
session_start();
include("config.php");


$username = $_POST['txtUsername'];
$password = $_POST['txtPassword'];

$sql = "SELECT * FROM user 
        WHERE user_nama='$username' 
        AND user_password='$password'";

$hasil = mysqli_query($config, $sql);

if(mysqli_num_rows($hasil) > 0){
    // JIKA KETEMU (LOGIN SUKSES)
    $data = mysqli_fetch_array($hasil);
    
    // Simpan identitas user ke sesi
    $_SESSION['username'] = $data['user_nama'];
    $_SESSION['namalengkap'] = $data['user_namalengkap']; 
    header("Location:welcome.php");
    exit();
} 
else {
    echo "<script>
            alert('Username atau Password Salah!');
            window.location='login1.php';
          </script>";
}
?>