<?php
include 'koneksi.php';

$nama_mahasiswa    = htmlspecialchars($_POST['nama_mahasiswa'] ?? '');
$npm               = htmlspecialchars($_POST['npm'] ?? '');
$kelas             = htmlspecialchars($_POST['kelas'] ?? '');
$status_kehadiran  = htmlspecialchars($_POST['status_kehadiran'] ?? '');
$bukti_foto         =$_FILES['bukti_foto']['name'];

if($bukti_foto != "") {
    $ekstensi_diperbolehkan = array('png','jpg','jpeg');
    $x = explode('.', $bukti_foto);
    $ekstensi = strtolower(end($x));
    $file_tmp = $_FILES['bukti_foto']['tmp_name'];
    $angka_acak = rand(1,999);
    $nama_gambar_baru = $angka_acak.'-'.$bukti_foto;

    if(in_array($ekstensi, $ekstensi_diperbolehkan) === true)  {     
        move_uploaded_file($file_tmp, 'gambar/'.$nama_gambar_baru);
        
        // --- BAGIAN SECURE CODING (BIND PARAM) ---
        
        // 1. Siapkan query dengan tanda tanya (?)
        $query = "INSERT INTO absensi_ukri (nama_mahasiswa, npm, kelas, status_kehadiran, bukti_foto) VALUES (?, ?, ?, ?, ?)";
        // 2. Prepare statement
        $stmt = $koneksi->prepare($query);
        
        // 3. Bind parameter
        // "sis" artinya: String (nama), Integer (harga), String (gambar)
        $stmt->bind_param("sssss", $nama_mahasiswa, $npm, $kelas, $status_kehadiran, $nama_gambar_baru);
        
        // 4. Eksekusi
        if($stmt->execute()){
            echo "<script>alert('Data berhasil ditambah.');window.location='index.php';</script>";
        } else {
            die ("Query gagal dijalankan: " . $stmt->error);
        }
        
        // 5. Tutup statement
        $stmt->close();
        
    } else {     
        echo "<script>alert('Ekstensi gambar salah.');window.location='tambah.php';</script>";
    }
}
?>
