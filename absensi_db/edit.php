<?php
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // --- MENGAMBIL DATA DENGAN AMAN ---
    $query = "SELECT * FROM absensi_ukri WHERE id = ?";
    $stmt = $koneksi->prepare($query);
    $stmt->bind_param("i", $id); // "i" karena ID adalah Integer
    $stmt->execute();
    
    // Mengambil hasil query
    $result = $stmt->get_result();
    $data = $result->fetch_assoc();
    
    
    
    if (!$data) {
        echo "<script>alert('Data tidak ditemukan');window.location='index.php';</script>";
        exit();
    }
    $current_status = $data['status_kehadiran'];
}
?>
<!DOCTYPE html>
<html>
<head> 
    <title>EDIT ABSENSI</title>
    <style>
    body { 
        font-family: sans-serif; 
        background-color: #f4f4f4; 
        padding: 0; 
        margin:0;
        flex-direction: column;
        min-height: 100vh;
        display: flex; 
    }
    .header-container{
        background-color: blue;
        width:100%;
        margin-bottom: 20px;
        padding: 25px;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        justify-content: space-between;
        display: flex;
        align-items: center;
    }
    .header-container h2 {
        margin: 0; 
        color: white;
        font-size: 24px;
        font-weight: 600;
    }
    .navbar {
            display: flex; 
            gap: 15px;     
            margin-right: 30px;
        }
        .navbar a {
            color: white;            
            text-decoration: none;    
            padding: 8px 12px;        
            border-radius: 4px;
            transition: background-color 0.3s ease; 
        }
    .container{
        background-color: white;
        width: 35%;
        margin: auto;
        padding: 20px;
        box-shadow: 0 4px 8px 0 rgba(0,0,0,0.2);
        border-radius: 5px;
        overflow: hidden;
        
    }
    
    h1{
        text-align: center;
        margin-top: 10px;
        margin-bottom: 10px:
        
    }

    .form-container{
        margin-top: 10px;
        margin-bottom: 10px;
    }

    input[name="nama_mahasiswa"] {
        width:100% ;
        padding: 5px 5px;
    }

    input[name="npm"] {
        width: 100%;
        padding: 5px 5px;
    }

    input[name="kelas"] {
        width: 100%;
        padding: 5px 5px;
    }

    button{
        background-color: green;
        color: white;
        width: 100%;
        font-weight: bold;
        padding: 5px 5px;
        display: block;
    }
    label{
        font-weight: bold;
        font-size: 15px;
    }
    .footer{
        width: 100%;
        color: black;             
        padding: 20px 0;
        text-align: center; 
        border-top: 1px solid #ddd;
    }
    </style>
</head>
<body>
    <div class="header-container">
            <h2>Absensi Mahasiswa</h2>
            <div class="navbar">
                <a href="index.php">Beranda</a>
                <a href="tambah.php">Tambah Absensi</a>
            </div>
        </div>

    <div class="container">
        <h1>Edit Absensi</h1>
        <hr>
    <div class="form-container">
        <form method="POST" action="proses_edit.php" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">
        <label>Nama Mahasiswa</label><br>
        <input type="text" name="nama_mahasiswa" value="<?php echo $data['nama_mahasiswa']; ?>" required><br><br>
        <label>NPM</label><br>
        <input type="number" name="npm" value="<?php echo $data['npm']; ?>" required><br><br>
        <label >Kelas</label><br>
        <input type="text" name="kelas" value="<?php echo $data['kelas'];?>" required><br><br>
        <label >Status Kehadiran</label><br>
         <label>
            <input type="radio" name="status_kehadiran" value="hadir" <?php echo ($current_status == 'Hadir') ? 'checked' : ''; ?> required>
            Hadir
        </label><br>
        <label>
            <input type="radio" name="status_kehadiran" value="sakit"<?php echo ($current_status == 'sakit') ? 'checked' : ''; ?> required>
            Sakit
        </label><br>
        
        <label>
            <input type="radio" name="status_kehadiran" value="izin"<?php echo ($current_status == 'izin') ? 'checked' : ''; ?> required>
            Izin
        </label><br><br>
        <label>Bukti Foto</label><br>
        <img src="gambar/<?php echo $data['bukti_foto']; ?>" style="width: 120px;"><br><br>
        <label>Ganti Bukti</label><br>
        <input type="file" name="bukti_foto"><br><br>
        <button type="submit">Update Produk</button>
    </form>
    </div>
    </div>
    <div class="footer">
        <hr>
        <p>Copyright &copy 2025 Muhammad Akmal Palqah</p>
    </div>
</body>
</html>

