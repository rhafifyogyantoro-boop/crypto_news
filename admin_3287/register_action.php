<?php
include("config.php");

$username = $_POST['txtUsername'];
$password = $_POST['txtPassword'];
$nama_lengkap = $_POST['txtNamaLengkap'];
$email = $_POST['txtEmail'];

$cek_dulu = mysqli_query($config, "SELECT user_nama FROM user WHERE user_nama='$username'");

if(mysqli_num_rows($cek_dulu) > 0){
    echo "<script>
            alert('Username sudah dipakai! Ganti dengan username lain.');
            window.location='register.php';
          </script>";
} else {
    $sql = "INSERT INTO user (user_nama, user_password, user_namalengkap, user_email) 
            VALUES ('$username', '$password', '$nama_lengkap', '$email')";
    
    $simpan = mysqli_query($config, $sql);
    if($simpan){
        echo "<script>
                alert('Pendaftaran Berhasil! Data kamu sudah tersimpan. Silakan Login.');
                window.location='login1.php'; // Pindah ke halaman login
              </script>";
    } else {
        echo "Gagal menyimpan: " . mysqli_error($config);
    }
}
?>