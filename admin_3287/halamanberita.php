<?php 
session_start(); 
include "config.php"; 
?> 

<!DOCTYPE html> 
<html lang="id"> 
<head> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - News Crypto</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background-image: url("btcoo.jpg");
            color: #333;
        }
        .navbar {
            background-color: #1a1a1a; 
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            font-size: 1.2rem;
            font-weight: 600;
            color: #b3a16b; 
        }

        .user-info {
            font-size: 0.9rem;
        }

        .btn-logout {
            background: #c0392b;
            color: white;
            padding: 5px 15px;
            text-decoration: none;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-left: 10px;
            transition: 0.3s;
        }

        .btn-logout:hover {
            background: #e74c3c;
        }
        .container {
            max-width: 1100px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        h3 {
            font-weight: 600;
            color: #ffffffff;
            position: relative;
        }
        h3::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: #b3a16b;
            margin-top: 5px;
            border-radius: 3px;
        }
        .btn-add {
            background-color: #b3a16b; 
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }

        .btn-add:hover {
            background-color: #968657;
            transform: translateY(-2px);
        }
        .table-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden; 
            overflow-x: auto; 
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead tr {
            background-color: #2c3e50; 
            color: #ffffff;
            text-align: left;
        }

        th, td {
            padding: 15px 20px;
        }

        th {
            font-weight: 500;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 1px;
        }

        tbody tr {
            border-bottom: 1px solid #dddddd;
        }

        tbody tr:nth-of-type(even) {
            background-color: #f8f9fa; 
        }

        tbody tr:hover {
            background-color: #f1f1f1; 
        }

        tbody tr:last-of-type {
            border-bottom: 2px solid #b3a16b;
        }
        .img-thumbnail {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .action-links {
            display: flex;
            gap: 10px;
            justify-content: center;
        }

        .btn-action {
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 0.8rem;
            transition: 0.3s;
        }

        .btn-edit { background-color: #3498db; } 
        .btn-edit:hover { background-color: #2980b9; }

        .btn-delete { background-color: #e74c3c; } 
        .btn-delete:hover { background-color: #c0392b; }

    </style>
</head> 
<body> 

    <nav class="navbar">
        <div class="navbar-brand">
            <i class="fas fa-coins"></i> Crypto News Admin
        </div>
        <div class="user-info">
            Halo, <b><?php echo $_SESSION['username']; ?></b>
            <a href="login.php" class="btn-logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="header-content">
            <h3 class="text-white">Data Berita</h3>
            <a href="berita_tambah.php" class="btn-add">
                <i class="fas fa-plus-circle"></i> Tambah Berita
            </a>
        </div>

        <div class="table-container">
            <table> 
                <thead>
                    <tr> 
                        <th width="5%">No.</th> 
                        <th width="20%">Judul</th> 
                        <th width="35%">Isi Berita</th> 
                        <th width="15%">Tanggal</th> 
                        <th width="10%">Gambar</th> 
                        <th width="15%" style="text-align: center;">Aksi</th> 
                    </tr> 
                </thead>
                <tbody>
                    <?php 
                    $sql = "SELECT berita_id, berita_judul, berita_isi, berita_tanggal, berita_gambar FROM berita ORDER BY berita_id DESC"; 
                    $hasil = mysqli_query($config, $sql); 
                    
                    // Penanganan jika data kosong
                    if(mysqli_num_rows($hasil) == 0){
                        echo "<tr><td colspan='6' align='center'>Belum ada data berita.</td></tr>";
                    }

                    $no=1; 
                    while ($data=mysqli_fetch_array($hasil)){ 
                        // Memotong teks isi berita agar tidak terlalu panjang di tabel
                        $isi_potong = substr($data['berita_isi'], 0, 100) . "...";
                    ?> 
                    <tr> 
                        <td><?php echo $no;?></td> 
                        <td><b><?php echo $data['berita_judul']?></b></td> 
                        <td style="font-size: 0.9rem; color: #666;"><?php echo $isi_potong ?></td> 
                        <td><?php echo $data['berita_tanggal']?></td> 
                        <td>
                            <img src="<?php echo $data['berita_gambar']?>" class="img-thumbnail" alt="Gbr">
                        </td>
                        <td> 
                            <div class="action-links">
                                <a href="berita_ubah.php?berita_id=<?php echo $data['berita_id'];?>" class="btn-action btn-edit" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="berita_hapus.php?berita_id=<?php echo $data['berita_id'];?>" class="btn-action btn-delete" title="Hapus" onclick="return confirm('Yakin ingin menghapus berita ini?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td> 
                    </tr> 
                    <?php 
                    $no++; 
                    } 
                    ?> 
                </tbody>
            </table>
        </div>
    </div>

</body> 
</html>